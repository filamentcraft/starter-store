<?php

declare(strict_types=1);

use App\Filament\Resources\Glazes\Pages\CreateGlaze;
use App\Filament\Resources\Glazes\Pages\ListGlazes;
use App\Filament\Resources\Products\Pages\EditProduct;
use App\Models\Glaze;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function (): void {
    Storage::fake('public');

    $this->seed();
    $this->actingAs(User::query()->sole());
});

it('lists the glazes in shop order', function (): void {
    Livewire::test(ListGlazes::class)
        ->assertCanSeeTableRecords(Glaze::query()->ordered()->get(), inOrder: true);
});

it('creates a glaze with a swatch colour', function (): void {
    Livewire::test(CreateGlaze::class)
        ->fillForm(['name' => 'Shino', 'slug' => 'shino', 'color' => '#e8c9a8', 'is_active' => true])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Glaze::query()->where('slug', 'shino')->value('color'))->toBe('#e8c9a8');
});

it('rejects a colour that is not a hex code', function (): void {
    Livewire::test(CreateGlaze::class)
        ->fillForm(['name' => 'Shino', 'slug' => 'shino', 'color' => 'rgb(1, 2, 3)'])
        ->call('create')
        ->assertHasFormErrors(['color']);
});

it('offers a product in the glazes picked on its form', function (): void {
    $plate = Product::query()->where('slug', 'side-plate')->sole();
    $glazes = Glaze::query()->whereIn('slug', ['chalk', 'wood-ash'])->pluck('id')->all();

    Livewire::test(EditProduct::class, ['record' => $plate->getRouteKey()])
        ->fillForm(['glazes' => $glazes])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($plate->glazes()->pluck('slug')->all())->toBe(['chalk', 'wood-ash']);
    $this->get('/products/side-plate')->assertOk()->assertSee('Wood ash');
});
