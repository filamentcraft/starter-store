<?php

declare(strict_types=1);

use App\Enums\ProductCollection;
use App\Models\Category;
use App\Models\Glaze;
use App\Models\Product;
use App\Storefront\CatalogStorefront;
use FilamentCraft\Commerce\Contracts\Storefront;
use FilamentCraft\Commerce\Data\CatalogQuery;
use FilamentCraft\Commerce\Data\ProductData;
use Illuminate\Support\Facades\Storage;

beforeEach(function (): void {
    Storage::fake('public');

    $this->seed();
    $this->store = app(Storefront::class);
});

it('is the bound storefront and builds root-relative urls', function (): void {
    expect($this->store)->toBeInstanceOf(CatalogStorefront::class)
        ->and($this->store->url('product', ['slug' => 'tide-mug']))->toBe('/products/tide-mug')
        ->and($this->store->url('category', ['slug' => 'bowls']))->toBe('/shop?category=bowls')
        ->and($this->store->url('cart'))->toBe('/cart')
        ->and($this->store->url('nowhere'))->toBe('#');
});

it('offers each product in its glazes, with swatches that preselect one', function (): void {
    $mug = $this->store->product('tide-mug');

    expect($mug)->toBeInstanceOf(ProductData::class)
        ->and($mug->hasStructuredVariants())->toBeTrue()
        ->and(array_map(fn ($variant): string => $variant->key, $mug->variantList()))->toBe(['tide-blue', 'oat', 'charcoal'])
        ->and($mug->variantLabel('oat'))->toBe('Oat')
        ->and($mug->options[0]->values[0]->color)->toBe('#5f7f8f')
        ->and($mug->swatches[1]->url)->toBe('/products/tide-mug?glaze=oat')
        ->and($this->store->product('dune-mugs')->variantList())->toBe([]);
});

it('stops offering a retired glaze', function (): void {
    Glaze::query()->where('slug', 'charcoal')->update(['is_active' => false]);

    expect(array_map(fn ($variant): string => $variant->key, $this->store->product('tide-mug')->variantList()))->toBe(['tide-blue', 'oat']);
});

it('fills the sale and gifts collections', function (): void {
    $sale = $this->store->products(new CatalogQuery(collection: ProductCollection::OnSale->value))->pluck('slug')->all();
    $gifts = $this->store->products(new CatalogQuery(collection: ProductCollection::UnderThirty->value));

    expect($sale)->toEqualCanonicalizing(['ocean-cup', 'charcoal-rice-bowl', 'side-plate', 'tall-bottle'])
        ->and($gifts)->not->toBeEmpty()
        ->and($gifts->every(fn (ProductData $product): bool => $product->priceMinor < 3000))->toBeTrue();
});

it('finds products and categories by id so rich-text links survive a rename', function (): void {
    $product = Product::query()->where('slug', 'pasta-bowl')->sole();
    $category = Category::query()->where('slug', 'plates')->sole();

    $product->update(['slug' => 'wide-pasta-bowl']);

    expect($this->store->productById((string) $product->getKey())?->url)->toBe('/products/wide-pasta-bowl')
        ->and($this->store->categoryById((string) $category->getKey())?->slug)->toBe('plates')
        ->and($this->store->productById('999999'))->toBeNull();
});

it('lists the store categories in the header menu', function (): void {
    $this->get('/')->assertOk()->assertSeeInOrder(['Tea &amp; coffee', 'Bowls', 'Plates', 'Vases &amp; bottles'], false);
});
