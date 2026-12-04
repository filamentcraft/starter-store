<?php

declare(strict_types=1);

namespace App\Models\Builders;

use App\Models\Glaze;
use Illuminate\Database\Eloquent\Builder;
use InvalidArgumentException;

/**
 * @extends Builder<Glaze>
 */
final class GlazeBuilder extends Builder
{
    /**
     * @param  Builder<Glaze>  $query
     */
    public static function from(Builder $query): self
    {
        return $query instanceof self ? $query : throw new InvalidArgumentException('Expected a glaze query.');
    }

    public function active(): static
    {
        return $this->where('is_active', true);
    }

    public function ordered(): static
    {
        return $this->orderBy('position')->orderBy('id');
    }
}
