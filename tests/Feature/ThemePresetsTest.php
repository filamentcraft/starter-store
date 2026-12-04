<?php

declare(strict_types=1);

use App\Themes\KilnLook;
use App\Themes\KilnStreetPreset;
use FilamentCraft\Ai\Support\Contrast;
use FilamentCraft\Enums\ThemeApplyMode;
use FilamentCraft\Models\Site;
use FilamentCraft\Support\ColorSchemes;
use FilamentCraft\Testing\ThemePresetTester;
use FilamentCraft\Theming\Presets\ThemePresetApplier;
use FilamentCraft\Theming\Presets\ThemePresetRegistry;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    Storage::fake('public');
});

it('ships a strict preset that renders every page', function (KilnLook $look): void {
    $this->seed();

    ThemePresetTester::for(new KilnStreetPreset($look))->assertStrict()->assertRendersEveryLocale();
})->with(KilnLook::cases());

it('authors every colour token with readable text', function (KilnLook $look, string $scheme): void {
    $tokens = $look->schemes()[$scheme];

    expect(array_keys($tokens))->toEqualCanonicalizing(ColorSchemes::REQUIRED_TOKENS);

    foreach ($tokens as $name => $color) {
        if (str_starts_with($name, 'on-')) {
            expect(Contrast::ratio($color, $tokens[substr($name, 3)]))->toBeGreaterThanOrEqual(4.5, "{$look->value} {$scheme}: {$name}");
        }
    }
})->with(KilnLook::cases())->with([KilnLook::SCHEME, KilnLook::SOFT, KilnLook::BAND]);

it('offers only the Kiln Street looks in the Themes panel', function (): void {
    expect(array_keys(app(ThemePresetRegistry::class)->all()))
        ->toBe(array_map(static fn (KilnLook $look): string => 'kiln-'.$look->value, KilnLook::cases()));
});

it('has a screenshot for every look', function (KilnLook $look): void {
    expect(public_path($look->screenshot()))->toBeFile();
})->with(KilnLook::cases());

it('restyles the shop with a full apply and keeps the catalog pages working', function (): void {
    $this->seed();
    $site = Site::query()->sole();

    app(ThemePresetApplier::class)->apply($site, new KilnStreetPreset(KilnLook::Shino), ThemeApplyMode::Full);

    expect($site->refresh()->settings_json['heading_font'])->toBe('fraunces');

    $this->get('/')->assertOk()->assertSee('Fired twice, opened slowly.');
    $this->get('/products/tide-mug')->assertOk()->assertSee('Glaze');
    $this->get('/shop')->assertOk()->assertSee('Pasta bowl');
});
