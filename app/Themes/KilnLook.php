<?php

declare(strict_types=1);

namespace App\Themes;

use Filament\Support\Contracts\HasLabel;

enum KilnLook: string implements HasLabel
{
    case Celadon = 'celadon';
    case Shino = 'shino';
    case Iron = 'iron';
    case Ash = 'ash';

    public const SCHEME = 'kiln';

    public const BAND = 'kiln-band';

    public const SOFT = 'kiln-soft';

    public function getLabel(): string
    {
        return match ($this) {
            self::Celadon => 'Celadon',
            self::Shino => 'Shino',
            self::Iron => 'Iron',
            self::Ash => 'Wood ash',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Celadon => 'Kiln Street as it ships: sea-green and white, a photo collage up top.',
            self::Shino => 'Warm cream and terracotta, with a slideshow from the studio.',
            self::Iron => 'Parchment and tenmoku brown, a split hero and gifts under £30.',
            self::Ash => 'Pale stone and charcoal, quiet type and a full-width banner.',
        };
    }

    /**
     * @return array<string, mixed>
     */
    public function style(): array
    {
        return [
            'color_scheme' => self::SCHEME,
            'schemes' => $this->schemes(),
            ...match ($this) {
                self::Celadon => ['heading_font' => 'young-serif', 'default_font' => 'karla', 'button_radius' => 24, 'box_radius' => 14, 'heading_scale' => 1.25],
                self::Shino => ['heading_font' => 'fraunces', 'default_font' => 'work-sans', 'button_radius' => 10, 'box_radius' => 18, 'heading_scale' => 1.3],
                self::Iron => ['heading_font' => 'newsreader', 'default_font' => 'figtree', 'button_radius' => 4, 'box_radius' => 6, 'heading_scale' => 1.35],
                self::Ash => ['heading_font' => 'instrument-serif', 'default_font' => 'instrument-sans', 'button_radius' => 0, 'box_radius' => 0, 'heading_scale' => 1.4],
            },
        ];
    }

    /**
     * @return array<string, array<string, string>>
     */
    public function schemes(): array
    {
        return array_map($this->withStatusColors(...), match ($this) {
            self::Celadon => [
                self::SCHEME => $this->scheme('#f5f7f6', '#1b201e', '#ffffff', '#e7edea', '#34403b', '#2f5d50', '#ffffff', '#b64d24', '#ffffff', '#5a6560'),
                self::SOFT => $this->scheme('#e7edea', '#1b201e', '#f7faf8', '#d9e3de', '#2c3631', '#2f5d50', '#ffffff', '#a8441e', '#ffffff', '#4d5853'),
                self::BAND => $this->scheme('#2f5d50', '#ffffff', '#295247', '#23473d', '#dcebe5', '#ffffff', '#2f5d50', '#f2b391', '#1b201e', '#bcd3ca'),
            ],
            self::Shino => [
                self::SCHEME => $this->scheme('#f7f2ea', '#2a211b', '#fffdf9', '#efe5d6', '#4a3a2e', '#a4492a', '#ffffff', '#4f6b58', '#ffffff', '#6f6258'),
                self::SOFT => $this->scheme('#efe5d6', '#2a211b', '#fbf7f0', '#e4d6c2', '#43342a', '#a4492a', '#ffffff', '#46604f', '#ffffff', '#64574d'),
                self::BAND => $this->scheme('#a4492a', '#ffffff', '#934025', '#82381f', '#fbe3d6', '#ffffff', '#a4492a', '#f6d3a8', '#2a211b', '#fbe2d6'),
            ],
            self::Iron => [
                self::SCHEME => $this->scheme('#f4f1ec', '#221c18', '#ffffff', '#e8e1d8', '#43372e', '#5b2d1c', '#ffffff', '#c0782f', '#221c18', '#6b5e55'),
                self::SOFT => $this->scheme('#e8e1d8', '#221c18', '#f7f3ee', '#ddd3c6', '#3d3129', '#5b2d1c', '#ffffff', '#c98a45', '#221c18', '#62564d'),
                self::BAND => $this->scheme('#5b2d1c', '#f7ece4', '#682f1c', '#743722', '#f1dccd', '#f7ece4', '#5b2d1c', '#e3a05a', '#221c18', '#d9b9a5'),
            ],
            self::Ash => [
                self::SCHEME => $this->scheme('#f3f3f1', '#1d1d1b', '#ffffff', '#e6e5e1', '#3d3c38', '#2b2b29', '#ffffff', '#8a6a3a', '#ffffff', '#62615c'),
                self::SOFT => $this->scheme('#e6e5e1', '#1d1d1b', '#f6f6f4', '#d9d8d3', '#363531', '#2b2b29', '#ffffff', '#7d5f32', '#ffffff', '#5a5954'),
                self::BAND => $this->scheme('#d6d3cb', '#1d1d1b', '#e2dfd8', '#cbc7bd', '#2e2d2a', '#1d1d1b', '#ffffff', '#6f5329', '#ffffff', '#4a4945'),
            ],
        });
    }

    public function screenshot(): string
    {
        return 'images/themes/kiln-'.$this->value.'/home.webp';
    }

    /**
     * @return array<string, string>
     */
    private function scheme(string $background, string $ink, string $surface, string $alt, string $onAlt, string $primary, string $onPrimary, string $accent, string $onAccent, string $neutral): array
    {
        return [
            'background' => $background,
            'on-background' => $ink,
            'surface' => $surface,
            'on-surface' => $ink,
            'surface-alt' => $alt,
            'on-surface-alt' => $onAlt,
            'primary' => $primary,
            'on-primary' => $onPrimary,
            'secondary' => $ink,
            'on-secondary' => $background,
            'accent' => $accent,
            'on-accent' => $onAccent,
            'neutral' => $neutral,
            'on-neutral' => $background,
        ];
    }

    /**
     * @param  array<string, string>  $colors
     * @return array<string, string>
     */
    private function withStatusColors(array $colors): array
    {
        return [
            ...$colors,
            'info' => '#2d5f8a',
            'on-info' => '#ffffff',
            'success' => '#2f6b3f',
            'on-success' => '#ffffff',
            'warning' => '#9a5a00',
            'on-warning' => '#ffffff',
            'danger' => '#b42318',
            'on-danger' => '#ffffff',
        ];
    }
}
