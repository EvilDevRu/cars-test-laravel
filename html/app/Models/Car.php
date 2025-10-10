<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Orchid\Filters\Filterable;
use Orchid\Screen\AsSource;

/**
 * @property int $id
 * @property string $name
 * @property int $comfort_level_id
 * @property int|null $driver_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property-read Collection<CarRental> $carRentalRelation
 */
class Car extends Model
{
    use HasFactory, AsSource, Filterable;

    protected $fillable = [
        'name',
        'comfort_level_id',
        'driver_id',
    ];

    protected $casts = [
        'comfort_level_id' => 'integer',
        'driver_id' => 'integer',
    ];

    /**
     * Get the rentals for the car.
     */
    public function carRentalRelation(): HasMany
    {
        return $this->hasMany(CarRental::class);
    }

    /**
     * Scope a query to only include cars available between dates.
     */
    public function scopeAvailableBetween($query, Carbon $start, Carbon $end)
    {
        return $query->whereDoesntHave('carRentalRelation', function ($q) use ($start, $end) {
            $q->whereBetween('rental_start', [$start, $end])
                ->orWhereBetween('rental_end', [$start, $end])
                ->orWhere(function ($q2) use ($start, $end) {
                    $q2->where('rental_start', '<', $start)
                        ->where('rental_end', '>', $end);
                });
        });
    }

    /**
     * Scope a query to only include cars with comfort levels allowed for current user.
     */
    public function scopeAllowedComfort($query, User $user)
    {
        $user->loadMissing('allowedComfortLevelsRelation');

        $allowedLevelIds = $user->allowedComfortLevelsRelation->map(fn ($level) => $level->comfort_level_id)->toArray();
        return $query->whereIn('comfort_level_id', $allowedLevelIds);
    }

    /**
     * Check if car is available between dates.
     */
    public function isAvailableBetween(Carbon $start, Carbon $end): bool
    {
        return !$this->carRentalRelation()
            ->where(function ($q) use ($start, $end) {
                $q->whereBetween('rental_start', [$start, $end])
                    ->orWhereBetween('rental_end', [$start, $end])
                    ->orWhere(function ($q2) use ($start, $end) {
                        $q2->where('rental_start', '<', $start)
                            ->where('rental_end', '>', $end);
                    });
            })
            ->exists();
    }
}
