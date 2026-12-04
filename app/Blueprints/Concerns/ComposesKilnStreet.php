<?php

declare(strict_types=1);

namespace App\Blueprints\Concerns;

use App\Blueprints\KilnStreetSite;
use App\Blueprints\Pages\CarePage;
use App\Blueprints\Pages\CartPage;
use App\Blueprints\Pages\CheckoutPage;
use App\Blueprints\Pages\HomePage;
use App\Blueprints\Pages\Page;
use App\Blueprints\Pages\ProductPage;
use App\Blueprints\Pages\ShopPage;
use App\Blueprints\Pages\StudioPage;
use App\Themes\KilnLook;
use FilamentCraft\Blueprints\BlueprintRegion;
use FilamentCraft\Enums\RegionName;
use FilamentCraft\Sections\Builtin\BannerSection;
use FilamentCraft\Sections\Builtin\FooterSection;
use FilamentCraft\Sections\Builtin\HeaderSection;

trait ComposesKilnStreet
{
    use BuildsSections;

    /**
     * @return list<Page>
     */
    protected function kilnPages(KilnLook $look): array
    {
        return [
            new HomePage($look),
            new ShopPage,
            new ProductPage,
            new CartPage,
            new CheckoutPage,
            new StudioPage,
            new CarePage,
        ];
    }

    /**
     * @return list<BlueprintRegion>
     */
    protected function kilnRegions(): array
    {
        return [
            BlueprintRegion::make(RegionName::Announcement)->sections([
                $this->section(BannerSection::class, [
                    'icon' => '',
                    'text' => 'Free UK delivery on orders over £'.KilnStreetSite::FREE_OVER.'. Pay when it arrives.',
                    'cta_label' => 'How delivery works',
                    'cta_url' => '/care',
                    'style' => 'bar',
                    'tone' => 'brand',
                    'dismissible' => true,
                ], scheme: KilnLook::BAND),
            ]),
            BlueprintRegion::make(RegionName::Header)->sections([
                $this->section(HeaderSection::class, [
                    'brand_text' => 'Kiln Street',
                    'show_brand_name' => true,
                    'cta_enabled' => true,
                    'cta_label' => 'Basket',
                    'cta_url' => '/cart',
                    'show_locale_switcher' => false,
                    'sticky' => true,
                    'sticky_style' => 'solid',
                    'show_border' => true,
                    'show_mobile_nav' => true,
                    'mobile_nav_cta' => true,
                    'mobile_nav_cta_icon' => 'heroicon-o-shopping-bag',
                ], [
                    ['id' => 'nav-shop-bar', 'type' => 'nav-link', 'settings' => ['label' => 'Shop', 'url' => '/shop', 'placement' => 'bottom_bar', 'icon' => 'heroicon-o-squares-2x2']],
                    ['id' => 'nav-shop', 'type' => 'nav-categories', 'settings' => ['label' => 'Shop', 'depth' => '1', 'url' => '/shop']],
                    ['id' => 'nav-studio', 'type' => 'nav-link', 'settings' => ['label' => 'The studio', 'url' => '/studio', 'placement' => 'everywhere', 'icon' => 'heroicon-o-fire']],
                    ['id' => 'nav-care', 'type' => 'nav-link', 'settings' => ['label' => 'Care & delivery', 'url' => '/care', 'placement' => 'header', 'icon' => 'heroicon-o-truck']],
                ]),
            ]),
            BlueprintRegion::make(RegionName::Footer)->sections([
                $this->section(FooterSection::class, [
                    'brand' => 'Kiln Street',
                    'description' => 'Stoneware thrown, glazed and fired in a small studio in Stokes Croft, Bristol.',
                    'copyright' => '© '.now()->year.' Kiln Street Pottery. 14 Picton Street, Bristol BS6 5QA.',
                    'density' => 'comfortable',
                    'shape' => 'clean',
                ], [
                    ['id' => 'col-shop', 'type' => 'column', 'settings' => ['heading' => 'Shop', 'stack' => false, 'links' => [
                        ['label' => 'Tea & coffee', 'url' => '/shop?category=tea-and-coffee'],
                        ['label' => 'Bowls', 'url' => '/shop?category=bowls'],
                        ['label' => 'Plates', 'url' => '/shop?category=plates'],
                        ['label' => 'Vases & bottles', 'url' => '/shop?category=vases'],
                    ]]],
                    ['id' => 'col-help', 'type' => 'column', 'settings' => ['heading' => 'Help', 'stack' => false, 'links' => [
                        ['label' => 'Care & delivery', 'url' => '/care'],
                        ['label' => 'Visit the studio', 'url' => '/studio'],
                        ['label' => 'Your basket', 'url' => '/cart'],
                    ]]],
                    ['id' => 'text-visit', 'type' => 'text', 'settings' => ['heading' => 'Visit', 'stack' => false, 'text' => "14 Picton Street, Bristol BS6 5QA\nSat–Sun, 10:00–16:00\nstudio@kilnstreet.example\n+44 117 496 0321"]],
                ], scheme: KilnLook::SOFT),
            ]),
        ];
    }
}
