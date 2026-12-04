<?php

declare(strict_types=1);

namespace App\Filament\Resources\Glazes\Pages;

use App\Filament\Resources\Glazes\GlazeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGlazes extends ListRecords
{
    protected static string $resource = GlazeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
