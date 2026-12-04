<?php

declare(strict_types=1);

namespace App\Themes;

use App\Blueprints\Concerns\ComposesKilnStreet;
use FilamentCraft\Theming\Presets\Contracts\ProvidesThemePresets;
use FilamentCraft\Theming\Presets\ThemePreset;
use Illuminate\Support\Facades\File;

final class KilnStreetPreset extends ThemePreset implements ProvidesThemePresets
{
    use ComposesKilnStreet;

    public function __construct(private readonly KilnLook $look) {}

    /**
     * @return list<self>
     */
    public static function themePresets(): array
    {
        return array_map(static fn (KilnLook $look): self => new self($look), KilnLook::cases());
    }

    public function slug(): string
    {
        return 'kiln-'.$this->look->value;
    }

    public function name(): string
    {
        return $this->look->getLabel();
    }

    public function description(): string
    {
        return $this->look->description();
    }

    public function style(): array
    {
        return $this->look->style();
    }

    public function pages(): array
    {
        return $this->kilnPages($this->look);
    }

    public function regions(): array
    {
        return $this->kilnRegions();
    }

    public function screenshots(): array
    {
        return File::exists(public_path($this->look->screenshot())) ? [$this->look->screenshot()] : [];
    }
}
