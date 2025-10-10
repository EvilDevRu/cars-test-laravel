<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * App\Models\Driver
 *
 * @property int $id
 * @property string $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    /**
     * Get the car assigned to the driver.
     */
    public function carRelation(): HasOne
    {
        return $this->hasOne(Car::class);
    }
}
