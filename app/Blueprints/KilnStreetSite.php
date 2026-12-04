<?php

declare(strict_types=1);

namespace App\Blueprints;

use App\Blueprints\Concerns\ComposesKilnStreet;
use App\Blueprints\Pages\Page;
use App\Support\SiteImages;
use App\Themes\KilnLook;
use FilamentCraft\Blueprints\SiteBlueprint;

final class KilnStreetSite extends SiteBlueprint
{
    use ComposesKilnStreet;

    public const SHIPPING = '5';

    public const FREE_OVER = '60';

    public function name(): string
    {
        return 'Kiln Street';
    }

    /**
     * @return list<Page>
     */
    public function pages(): array
    {
        return $this->kilnPages(KilnLook::Celadon);
    }

    public function regions(): array
    {
        return $this->kilnRegions();
    }

    public function siteSettings(): array
    {
        return [
            ...KilnLook::Celadon->style(),
            'seo' => [
                'description' => 'Handmade stoneware mugs, bowls, plates and vases from a small pottery in Bristol. Free UK delivery over £'.self::FREE_OVER.'.',
                'og_image' => SiteImages::path('green-set'),
            ],
        ];
    }
}
