<?php

declare(strict_types=1);

namespace App\Blueprints\Pages;

use App\Blueprints\KilnStreetSite;
use App\Enums\ProductCollection;
use App\Sections\GlazesSection;
use App\Themes\KilnLook;
use FilamentCraft\Blueprints\BlueprintSection;
use FilamentCraft\Sections\Builtin\CategoryGridSection;
use FilamentCraft\Sections\Builtin\HeroSection;
use FilamentCraft\Sections\Builtin\ImageTextSection;
use FilamentCraft\Sections\Builtin\NewsletterSection;
use FilamentCraft\Sections\Builtin\ProductCarouselSection;
use FilamentCraft\Sections\Builtin\StoreHeroSection;
use FilamentCraft\Sections\Builtin\TestimonialsSection;

final class HomePage extends Page
{
    public function __construct(private readonly KilnLook $look = KilnLook::Celadon) {}

    public function name(): string
    {
        return 'Home';
    }

    public function slug(): string
    {
        return 'home';
    }

    public function description(): string
    {
        return 'Handmade stoneware mugs, bowls, plates and vases, thrown and fired in a small Bristol pottery.';
    }

    public function isHomepage(): bool
    {
        return true;
    }

    public function sections(): array
    {
        return [
            $this->look === KilnLook::Shino ? $this->slideshow() : $this->storeHero(),
            $this->categories(),
            $this->carousel('featured', 'The ones people come back for', 'Our steadiest shapes. We throw them every week, so they are rarely out for long.', 'Shop everything'),
            $this->story(),
            match ($this->look) {
                KilnLook::Shino => $this->carousel(ProductCollection::OnSale->value, 'Seconds and last glazes', 'A run that came out of the kiln a little wild, or the last of a glaze we have stopped mixing.', 'Shop everything'),
                KilnLook::Iron => $this->carousel(ProductCollection::UnderThirty->value, 'Gifts under £30', 'Cups, small bowls and side plates that fit in a small parcel.', 'Shop everything'),
                default => $this->carousel('new', 'Out of the last firing', 'New glazes and shapes from the kiln we opened this month.', 'See what is new'),
            },
            $this->section(GlazesSection::class, [
                'eyebrow' => 'Mixed in the studio',
                'heading' => 'Six glazes, all our own.',
                'intro' => 'We mix every glaze from raw materials, so the colours shift a little from one firing to the next. Pick one on any product page.',
                'density' => 'comfortable',
            ]),
            $this->testimonials(),
            $this->section(NewsletterSection::class, [
                'heading' => 'Hear when the kiln opens.',
                'subheading' => 'We fire every six weeks. One short email when a firing comes out, a day before it goes on the shop.',
                'placeholder' => 'you@example.com',
                'button_label' => 'Tell me',
                'success_message' => 'You are on the list. The next firing is due in a few weeks.',
            ]),
        ];
    }

    private function storeHero(): BlueprintSection
    {
        return $this->section(StoreHeroSection::class, [
            'eyebrow' => 'Thrown in Bristol',
            'heading' => 'Stoneware for the table you already have.',
            'subheading' => 'Mugs, bowls and plates made on the wheel in our Stokes Croft studio, glazed in small batches and fired twice. No two come out quite the same.',
            'primary_label' => 'Shop the pottery',
            'secondary_label' => 'Visit the studio',
            'secondary_url' => '/studio',
            'image' => $this->image($this->look === KilnLook::Ash ? 'green-set' : 'throwing'),
            'image_2' => 'products/tide-mug.jpg',
            'image_3' => 'products/tenmoku-bowl.jpg',
            'layout' => match ($this->look) {
                KilnLook::Iron => 'split',
                KilnLook::Ash => 'banner',
                default => 'collage',
            },
            'density' => $this->look === KilnLook::Ash ? 'comfortable' : 'airy',
        ], $this->blocks('perk', [
            ['icon' => 'heroicon-o-truck', 'label' => 'Free UK delivery over £'.KilnStreetSite::FREE_OVER],
            ['icon' => 'heroicon-o-banknotes', 'label' => 'Pay when it arrives'],
            ['icon' => 'heroicon-o-arrow-path', 'label' => '30 days to change your mind'],
        ]));
    }

    private function slideshow(): BlueprintSection
    {
        return $this->section(HeroSection::class, [
            'eyebrow' => 'Thrown in Bristol',
            'heading' => 'Stoneware for the table you already have.',
            'subheading' => 'Mugs, bowls and plates made on the wheel in our Stokes Croft studio, glazed in small batches and fired twice.',
            'cta_enabled' => true,
            'cta_label' => 'Shop the pottery',
            'cta_url' => '/shop',
            'cta_secondary_label' => 'Visit the studio',
            'cta_secondary_url' => '/studio',
            'supporting_text' => 'Free UK delivery over £'.KilnStreetSite::FREE_OVER.'. Pay when it arrives.',
            'bg_image' => $this->image('throwing'),
            'media_mode' => 'background',
            'overlay_opacity' => 45,
            'autoplay' => true,
            'autoplay_interval' => 6,
            'show_arrows' => true,
            'show_dots' => true,
            'layout' => 'spotlight',
            'content_align' => 'start',
            'density' => 'airy',
            'shape' => 'clean',
            'surface_style' => 'none',
            'backdrop' => 'none',
            'heading_effect' => 'none',
            'heading_highlight' => '',
            'rotating_words' => '',
            'cta_style' => 'default',
        ], $this->blocks('slide', [
            ['image' => $this->image('throwing'), 'heading' => '', 'text' => '', 'button_label' => '', 'button_url' => ''],
            ['image' => $this->image('kiln-glow'), 'heading' => 'Fired twice, opened slowly.', 'text' => 'The glaze firing climbs to 1280 °C, then takes two days to cool before we open the kiln.', 'button_label' => 'How a mug is made', 'button_url' => '/studio'],
            ['image' => $this->image('vase-row'), 'heading' => 'Vases for one stem or an armful.', 'text' => 'Bottles, ring vases and moon jars in cream, oat and speckled glazes.', 'button_label' => 'Shop vases', 'button_url' => '/shop?category=vases'],
        ]));
    }

    private function categories(): BlueprintSection
    {
        return $this->section(CategoryGridSection::class, [
            'eyebrow' => '',
            'heading' => 'Shop by shape',
            'intro' => '',
            'columns' => '4',
            'mobile_columns' => '2',
            'limit' => 4,
            'density' => 'comfortable',
        ]);
    }

    private function carousel(string $collection, string $heading, string $intro, string $viewAll): BlueprintSection
    {
        return $this->section(ProductCarouselSection::class, [
            'eyebrow' => '',
            'heading' => $heading,
            'intro' => $intro,
            'view_all_label' => $viewAll,
            'collection' => $collection,
            'limit' => 8,
            'show_swatches' => true,
            'density' => 'comfortable',
        ]);
    }

    private function story(): BlueprintSection
    {
        return $this->section(ImageTextSection::class, [
            'eyebrow' => 'The studio',
            'title' => 'Every piece goes through the kiln twice.',
            'body' => 'Once to around 1000 °C to harden the clay, then again at 1280 °C once it is glazed. The second firing takes a day to climb and two days to cool, and we only open the kiln when it drops below 100 °C. Rush it and the glaze cracks.',
            'url' => '/studio',
            'label' => 'How a mug is made',
            'image' => $this->image('kiln-glow'),
            'media_placement' => $this->look === KilnLook::Iron ? 'end' : 'start',
            'align' => 'start',
        ], scheme: KilnLook::BAND);
    }

    private function testimonials(): BlueprintSection
    {
        return $this->section(TestimonialsSection::class, [
            'eyebrow' => '',
            'title' => 'From people who use them every day.',
            'intro' => '',
            'layout' => 'cards',
            'align' => 'start',
            'shape' => 'contained',
            'density' => 'comfortable',
        ], $this->blocks('quote', [
            ['quote' => 'I bought one Tide mug three years ago. There are now six in the cupboard and nobody in the house will drink from anything else.', 'name' => 'Owen Pritchard', 'role' => 'Cardiff', 'avatar' => ''],
            ['quote' => 'The pasta bowls are exactly the right depth. Wide enough for a proper portion, deep enough that nothing slides off.', 'name' => 'Arjun Mehta', 'role' => 'Bath', 'avatar' => ''],
            ['quote' => 'One bowl arrived chipped. They had a new one in the post the next morning and told me to keep the old one for the garden.', 'name' => 'Samuel Okafor', 'role' => 'Leeds', 'avatar' => ''],
            ['quote' => 'We use the dinner plates in the café every day. Two years in, not one has crazed, and they still go in the dishwasher.', 'name' => 'Rhys Morgan', 'role' => 'Swansea', 'avatar' => ''],
        ]), scheme: KilnLook::SOFT);
    }
}
