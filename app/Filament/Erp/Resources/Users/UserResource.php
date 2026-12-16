<?php

namespace App\Filament\Erp\Resources\Users;

use App\Filament\Erp\Resources\Users\Pages;
use App\Filament\Erp\Resources\Users\Schemas\UserForm;
use App\Filament\Erp\Resources\Users\Tables\UsersTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

// [MIGRATION-TARGET] prototype "users" collection + applyRBAC() -> User + policies
class UserResource extends Resource
{
    protected static ?string $model = User::class;

    public static function getNavigationGroup(): \UnitEnum|string|null
    {
        return 'Administration';
    }

    public static function getNavigationLabel(): \Illuminate\Contracts\Support\Htmlable|string
    {
        return 'Users';
    }

    public static function getNavigationIcon(): BackedEnum|\Illuminate\Contracts\Support\Htmlable|string|null
    {
        return Heroicon::OutlinedUsers;
    }
    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
