<?php

namespace App\Filament\Wms\Pages;

use App\Exceptions\CreditLimitExceededException;
use App\Exceptions\InsufficientStockException;
use App\Models\Cup;
use App\Models\FranchiseOrder;
use App\Models\RawMaterial;
use App\Services\OrderingService;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Illuminate\Contracts\Support\Htmlable;

class FranchiseOrderPage extends Page
{
    use InteractsWithSchemas;

    protected string $view = 'filament.wms.pages.franchise-order';

    public ?array $data = [];

    public static function getNavigationGroup(): ?string
    {
        return 'Ordering';
    }

    public static function getNavigationLabel(): string|Htmlable
    {
        return 'Franchise Order';
    }

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-shopping-bag';
    }

    public function mount(): void
    {
        $user = auth()->user();

        $this->form->fill([
            'cup_id' => null,
            'cup_count' => 1,
            'current_cup_stock' => null,
            'raw_material_id' => null,
            'current_raw_material_stock' => null,
            'proof' => null,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        $isFranchise = auth()->user()->isFranchise();

        return $schema
            ->statePath('data')
            ->components([
                Select::make('cup_id')
                    ->label('Cup Variant')
                    ->options(fn () => Cup::where('status', true)
                        ->orderBy('size')
                        ->orderBy('color')
                        ->get()->mapWithKeys(
                            fn (Cup $c) => [$c->id => "{$c->size} - {$c->color} (" . number_format((float) $c->price, 2) . ")"]
                        ))
                    ->searchable()
                    ->required(),
                TextInput::make('cup_count')
                    ->label('Desired Cup Count')
                    ->numeric()
                    ->minValue(1)
                    ->required(),
                TextInput::make('current_cup_stock')
                    ->label('Current Cup Stock On Hand')
                    ->numeric()
                    ->minValue(0)
                    ->required()
                    ->helperText('Current cup stock at this branch (live ERP data)'),
                Select::make('raw_material_id')
                    ->label('Raw Material')
                    ->options(fn () => RawMaterial::where('status', true)
                        ->orderBy('name')
                        ->get()->mapWithKeys(
                            fn (RawMaterial $rm) => [$rm->id => "{$rm->name} ({$rm->unit}) - ratio: {$rm->conversion_ratio}"]
                        ))
                    ->searchable()
                    ->required(),
                TextInput::make('current_raw_material_stock')
                    ->label('Current Raw Material Stock On Hand')
                    ->numeric()
                    ->minValue(0)
                    ->required()
                    ->helperText('Current raw material stock at this branch (live ERP data)'),
                TextInput::make('proof')
                    ->label('Payment Proof Reference')
                    ->placeholder('GCash TRX-XXXXXXX')
                    ->maxLength(255)
                    ->helperText('Reference string for the baseline — file upload lands in [TODO(v2)]'),
            ]);

    }

    public function create(): void
    {
        $data = $this->form->getState();
        $user = auth()->user();
        $branchId = (int) ($user->isFranchise() ? $user->branch_id : 1);

        $cup = Cup::query()->whereKey($data['cup_id'])->firstOrFail();
        $rawMaterial = RawMaterial::query()->whereKey($data['raw_material_id'])->firstOrFail();

        // Compute required raw material qty = cup_count × conversion_ratio
        $needed_qty = (int) ($data['cup_count'] * $rawMaterial->conversion_ratio);

        try {
            // Check live ERP raw material stock via branch stock levels
            $branch = $user->isFranchise() ? $user->branch : \App\Models\Branch::query()->whereKey($branchId)->firstOrFail();

            $branchRawMaterialStock = $branch->rawMaterialStocks()
                ->where('raw_material_id', $rawMaterial->id)
                ->first();

            if (!$branchRawMaterialStock) {
                throw new InsufficientStockException(
                    "No raw material stock record found for {$rawMaterial->name} at branch #{$branch->code}"
                );
            }

            $available_qty = (int) $branchRawMaterialStock->stock_quantity;

            if ($available_qty < $needed_qty) {
                throw new InsufficientStockException(
                    "Insufficient stock for {$rawMaterial->name} ({$available_qty} available, {$needed_qty} needed for {$data['cup_count']} cups). ".
                    "Request: increase branch raw material stock or reduce cup count."
                );
            }

            // Generate order number
            $orderNumber = \App\Support\Sequence::next('FR', 'franchise_orders', 'order_number', 9000);

            // Create FranchiseOrder
            $franchiseOrder = FranchiseOrder::create([
                'order_number' => $orderNumber,
                'branch_id' => $branch->id,
                'cup_id' => $cup->id,
                'raw_material_id' => $rawMaterial->id,
                'qty' => $data['cup_count'],
                'status' => 'Pending',  // Will be approved by WMS
                'payment_method' => 'Cash',  // Default; will be updated when payment received
                'payment_received_at' => null,
                'delivered_by' => null,
                'archived_at' => null,
            ]);

            // Write audit log: Franchise placed order
            app(\App\Services\AuditLogger::class)->logUser(
                $user,
                "Placed franchise order {$franchiseOrder->order_number}: {$data['cup_count']}x {$cup->size} - {$cup->color}, {$needed_qty}x {$rawMaterial->name}",
                \App\Enums\Severity::Medium,
                $franchiseOrder
            );

            // Notify admins and the ordering branch's users.
            $recipients = \App\Models\User::query()
                ->where(function ($q) use ($branch) {
                    $q->where('role', \App\Enums\UserRole::Admin)
                        ->orWhere('branch_id', $branch->id);
                })
                ->whereKeyNot($user->id)
                ->get();

            foreach ($recipients as $recipient) {
                $recipient->notify(new \App\Notifications\WmsEventNotification(
                    'Order',
                    "Franchise order {$franchiseOrder->order_number} requires approval: {$data['cup_count']}x {$cup->size} - {$cup->color}. " .
                    "Raw material needed: {$needed_qty}x {$rawMaterial->name}. " .
                    "Current stock: {$available_qty}. " .
                    "Payment proof: " . ($data['proof'] ?? 'pending') . "."
                ));
            }

            Notification::make()
                ->title("Franchise order {$franchiseOrder->order_number} placed")
                ->body("{$data['cup_count']}x {$cup->size} - {$cup->color} — raw material check: {$available_qty} available, {$needed_qty} needed. Awaiting WMS approval.")
                ->success()
                ->send();

            $this->redirect('/wms/franchise-orders');

        } catch (InsufficientStockException|CreditLimitExceededException $e) {
            Notification::make()
                ->title('Order rejected')
                ->body($e->getMessage())
                ->danger()
                ->send();
            return;
        }
    }
}