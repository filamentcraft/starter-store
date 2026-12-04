<?php

declare(strict_types=1);

namespace App\Filament\Resources\Glazes;

use App\Filament\Resources\Glazes\Pages\CreateGlaze;
use App\Filament\Resources\Glazes\Pages\EditGlaze;
use App\Filament\Resources\Glazes\Pages\ListGlazes;
use App\Filament\Resources\Glazes\Schemas\GlazeForm;
use App\Filament\Resources\Glazes\Tables\GlazesTable;
use App\Models\Glaze;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class GlazeResource extends Resource
{
    protected static ?string $model = Glaze::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSwatch;

    protected static string|UnitEnum|null $navigationGroup = 'Shop';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return GlazeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GlazesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGlazes::route('/'),
            'create' => CreateGlaze::route('/create'),
            'edit' => EditGlaze::route('/{record}/edit'),
        ];
    }
}
