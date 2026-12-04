<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ProductCollection: string implements HasLabel
{
    case OnSale = 'sale';
    case UnderThirty = 'under-30';

    public function getLabel(): string
    {
        return match ($this) {
            self::OnSale => 'Seconds and sale',
            self::UnderThirty => 'Gifts under £30',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $collection): array => [$collection->value => $collection->getLabel()])->all();
    }
}
