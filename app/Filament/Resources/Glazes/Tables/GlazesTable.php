<?php

declare(strict_types=1);

namespace App\Filament\Resources\Glazes\Tables;

use App\Models\Builders\GlazeBuilder;
use App\Models\Glaze;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class GlazesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('position')
            ->defaultSort('position')
            ->modifyQueryUsing(fn (GlazeBuilder $query): GlazeBuilder => $query->withCount('products'))
            ->columns([
                ColorColumn::make('color')->label(''),
                TextColumn::make('name')
                    ->searchable()
                    ->description(fn (Glaze $record): ?string => $record->description),
                TextColumn::make('products_count')->label('Products')->numeric(),
                ToggleColumn::make('is_active')->label('Offered'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
