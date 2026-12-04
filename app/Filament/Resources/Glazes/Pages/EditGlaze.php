<?php

declare(strict_types=1);

namespace App\Filament\Resources\Glazes\Pages;

use App\Filament\Resources\Glazes\GlazeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGlaze extends EditRecord
{
    protected static string $resource = GlazeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
