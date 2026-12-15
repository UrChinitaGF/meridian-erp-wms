<?php

namespace App\Filament\Wms\Pages;

use App\Exceptions\CreditLimitExceededException;
use App\Exceptions\InsufficientStockException;
use App\Models\Branch;
use App\Models\Product;
use App\Services\OrderingService;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Schema;

// [MIGRATION-TARGET] prototype wms_app.html handleOrderSubmit -> PlaceOrder page
class PlaceOrder extends Page
{
    use InteractsWithSchemas;

    protected string $view = 'filament.wms.pages.place-order';

    public ?array $data = [];

    public static function getNavigationGroup(): \UnitEnum|string|null
    {
        return 'Ordering';
    }

    public static function getNavigationLabel(): \Illuminate\Contracts\Support\Htmlable|string
    {
        return 'Place Order';
    }

    public static function getNavigationIcon(): BackedEnum|\Illuminate\Contracts\Support\Htmlable|string|null
    {
        return 'heroicon-o-shopping-bag';
    }

    public function mount(): void
    {
        $user = auth()->user();

        $this->form->fill([
            'branch_id' => $user->isBranchUser() ? $user->branch_id : null,
            'product_id' => null,
            'qty' => 1,
            'proof' => null,
        ]);
    }

    public function form(Schema $schema): Schema
    {
        $isBranchUser = auth()->user()->isBranchUser();

        // [CRITICAL] statePath('data') binds every field to the public $data
        // array declared above. Without it the inputs target nonexistent
        // component properties, typed values are silently dropped, and
        // getState() always returns nulls -> "field is required" errors on a
        // visibly filled form (this was the 2026-12-15 Place Order bug).
        // Filament's own form pages (CreateRecord, EditRecord, Login) all set
        // this; any future custom Page with a form must too.
        return $schema
            ->statePath('data')
            ->components([
                Select::make('branch_id')
                    ->label('Branch')
                    ->options(fn () => Branch::query()->orderBy('code')->get()->mapWithKeys(
                        fn (Branch $b) => [$b->id => "{$b->code} — {$b->name}"],
                    ))
                    ->disabled($isBranchUser)
                    ->required(),
                Select::make('product_id')
                    ->label('Product')
                    // [CRITICAL] Options are built from LIVE ERP inventory and
                    // prices on every render — never a cached copy (invariant §6.1).
                    ->options(fn () => Product::query()->where('status', 'Active')->orderBy('sku')->get()->mapWithKeys(
                        fn (Product $p) => [$p->id => "{$p->sku} — {$p->name} ($" . number_format((float) $p->price, 2) . ', ' . $p->stock . ' in stock)'],
                    ))
                    ->searchable()
                    ->required(),
                TextInput::make('qty')
                    ->label('Quantity')
                    ->numeric()
                    ->minValue(1)
                    ->required(),
                TextInput::make('proof')
                    ->label('Payment Proof Reference')
                    ->placeholder('GCash TRX-40192')
                    ->maxLength(255)
                    ->helperText('Reference string for the baseline — file upload lands in [TODO(v2)].'),
            ]);
    }

    public function create(): void
    {
        $data = $this->form->getState();
        $user = auth()->user();
        $branchId = (int) ($user->isBranchUser() ? $user->branch_id : $data['branch_id']);

        try {
            // [CRITICAL] Real guards run inside OrderingService within a DB
            // transaction; Livewire validation is convenience only (invariant §6.2).
            $order = app(OrderingService::class)->placeBranchOrder(
                $branchId,
                (int) $data['product_id'],
                (int) $data['qty'],
                filled($data['proof'] ?? null) ? $data['proof'] : null,
            );
        } catch (InsufficientStockException|CreditLimitExceededException $e) {
            Notification::make()
                ->title('Order rejected')
                ->body($e->getMessage())
                ->danger()
                ->send();

            return;
        }

        Notification::make()
            ->title("Order {$order->order_number} placed")
            ->body($order->items . ' — $' . number_format((float) $order->total, 2) . '. Outstanding balance updated; awaiting payment proof.')
            ->success()
            ->send();

        $this->redirect('/wms/branch-orders');
    }
}
