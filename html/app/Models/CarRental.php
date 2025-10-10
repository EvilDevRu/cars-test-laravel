<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * App\Models\CarRental
 *
 * @property int $id
 * @property int $car_id
 * @property int $user_id
 * @property Carbon $rental_start
 * @property Carbon $rental_end
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property-read Car $carRelation
 * @property-read User $userRelation
 */
class CarRental extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_id',
        'user_id',
        'rental_start',
        'rental_end',
        'status',
    ];

    protected $casts = [
        'rental_start' => 'datetime',
        'rental_end' => 'datetime',
    ];

    /**
     * Get the car that owns the rental.
     */
    public function carRelation(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    /**
     * Get the user that owns the rental.
     */
    public function userRelation(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
