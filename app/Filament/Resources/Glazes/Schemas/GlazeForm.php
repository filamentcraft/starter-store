<?php

declare(strict_types=1);

namespace App\Filament\Resources\Glazes\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class GlazeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(60)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $operation, ?string $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                        TextInput::make('slug')
                            ->required()
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->helperText('Used in product links, for example ?glaze=oat.'),
                        ColorPicker::make('color')
                            ->required()
                            ->regex('/^#[0-9a-fA-F]{6}$/')
                            ->helperText('The swatch shoppers click on product pages and cards.'),
                        Toggle::make('is_active')
                            ->label('Offered in the shop')
                            ->helperText('Switch off to stop selling this glaze without touching the products.')
                            ->default(true)
                            ->inline(false),
                        Textarea::make('description')
                            ->rows(3)
                            ->maxLength(240)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
