<?php

namespace App\Models;

use App\Enums\AddonType;
use App\Models\Scopes\ActiveScope;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * Represents an add-on that can be added to trips.
 *
 * @property string $name
 * @property float $price_per_unit
 * @property string|null $description
 * @property int $total_stock
 * @property AddonType $type
 * @property bool $is_active
 * @scope ActiveScope
 * @function active
 */
#[Fillable(['name', 'price_per_unit', 'description', 'total_stock', 'type', 'is_active'])]
class Addon extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected function casts(): array
    {
        return [
            'price_per_unit' => 'decimal:2',
            'total_stock' => 'integer',
            'is_active' => 'boolean',
            'type' => AddonType::class,
        ];
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
