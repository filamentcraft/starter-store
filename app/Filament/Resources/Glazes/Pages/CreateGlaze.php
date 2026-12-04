<?php

declare(strict_types=1);

namespace App\Filament\Resources\Glazes\Pages;

use App\Filament\Resources\Glazes\GlazeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateGlaze extends CreateRecord
{
    protected static string $resource = GlazeResource::class;
}
