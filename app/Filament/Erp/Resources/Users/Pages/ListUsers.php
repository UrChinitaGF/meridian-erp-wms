<?php

namespace App\Filament\Erp\Resources\Users\Pages;

use App\Filament\Erp\Resources\Users\UserResource;
use App\Filament\Pages\BaseListRecord;

class ListUsers extends BaseListRecord
{
    protected static string $resource = UserResource::class;
}
