<?php

declare(strict_types=1);

use App\Models\Glaze;
use App\Models\User;
use App\Sections\GlazesSection;
use FilamentCraft\Models\Site;
use FilamentCraft\Records\RecordSources;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    Storage::fake('public');

    $this->seed();
});

it('shows the glazes on the homepage from the glazes table', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('Six glazes, all our own.')
        ->assertSee(['Tide blue', 'Wood ash'])
        ->assertSee('4 pieces in this glaze');
});

it('hides a retired glaze from shoppers but keeps it in the editor list', function (): void {
    Glaze::query()->where('slug', 'tenmoku')->update(['is_active' => false]);

    $sources = app(RecordSources::class);
    $site = Site::query()->sole();

    $this->get('/')->assertOk()->assertDontSee('An iron glaze, almost black');

    expect(collect($sources->rows($site, GlazesSection::SOURCE))->pluck('label')->all())->toContain('Tenmoku')
        ->and(collect($sources->items($site, GlazesSection::SOURCE))->pluck('name')->all())->not->toContain('Tenmoku');
});

it('saves a glaze edited from the editor side panel', function (): void {
    $this->actingAs(User::query()->sole());

    $source = app(RecordSources::class)->find(GlazesSection::SOURCE);
    $site = Site::query()->sole();
    $glaze = Glaze::query()->where('slug', 'oat')->sole();

    $source?->save($site, (string) $glaze->getKey(), ['name' => 'Oatmeal', 'slug' => 'oat', 'color' => '#d9ccb1', 'is_active' => true]);

    expect($glaze->refresh()->name)->toBe('Oatmeal');
    $this->get('/')->assertSee('Oatmeal');
});
