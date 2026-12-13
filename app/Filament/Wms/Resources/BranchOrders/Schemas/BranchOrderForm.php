<?php

namespace App\Filament\Wms\Resources\BranchOrders\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

// Only used by the admin edit page (status/proof corrections). Orders are
// born exclusively through OrderingService::placeBranchOrder (PlaceOrder page)
// so the guards can never be bypassed by a form.
class BranchOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('proof')->maxLength(255)->label('Proof Reference'),
                TextInput::make('proof_path')->maxLength(255)->label('Proof File Path')->disabled(),
            ]);
    }
}
