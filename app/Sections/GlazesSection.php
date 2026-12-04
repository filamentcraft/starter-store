<?php

declare(strict_types=1);

namespace App\Sections;

use FilamentCraft\Enums\Sections\SectionDensity;
use FilamentCraft\Sections\BladeSection;
use FilamentCraft\Sections\Preset;
use FilamentCraft\Settings\Types\ColorScheme;
use FilamentCraft\Settings\Types\EnumButtons;
use FilamentCraft\Settings\Types\Group;
use FilamentCraft\Settings\Types\Records;
use FilamentCraft\Settings\Types\Text;
use FilamentCraft\Settings\Types\Textarea;
use FilamentCraft\Support\ColorSchemes;

final class GlazesSection extends BladeSection
{
    public const SOURCE = 'glazes';

    protected static string $view = 'sections.glazes';

    public static function slug(): string
    {
        return 'kiln-glazes';
    }

    public static function name(): string
    {
        return 'Glazes';
    }

    public static function description(): string
    {
        return 'The glazes you sell, with their colour and a note. Edit them right here.';
    }

    public static function icon(): string
    {
        return 'heroicon-o-swatch';
    }

    public static function category(): string
    {
        return 'commerce';
    }

    public static function cacheable(): bool
    {
        return false;
    }

    public static function settings(): array
    {
        return [
            Group::make('content_group')->label('Content'),
            Text::make('eyebrow')->label('Eyebrow'),
            Text::make('heading')->label('Heading')->default('Our glazes'),
            Textarea::make('intro')->label('Intro'),
            Records::make(self::SOURCE)->label('Glazes'),
            Group::make('style_group')->label('Style')->collapsed(),
            EnumButtons::make('density')->label('Spacing')->enum(SectionDensity::class)->default(SectionDensity::Comfortable->value),
            ColorScheme::make('scheme')->label('Colour scheme'),
        ];
    }

    public static function presets(): array
    {
        return [
            Preset::make('kiln', 'Glaze chart')->settings([
                'eyebrow' => 'Mixed in the studio',
                'heading' => 'Six glazes, all our own.',
                'intro' => 'We mix every glaze from raw materials, so the colours shift a little from firing to firing.',
                'density' => SectionDensity::Comfortable->value,
                'scheme' => ColorSchemes::INHERIT,
            ]),
        ];
    }

    public static function defaults(): array
    {
        return [
            'settings' => [
                'eyebrow' => '',
                'heading' => 'Our glazes',
                'intro' => '',
                'density' => SectionDensity::Comfortable->value,
                'scheme' => ColorSchemes::INHERIT,
            ],
            'blocks' => [],
        ];
    }
}
