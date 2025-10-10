<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * App\Models\UserAllowedComfortLevel
 *
 * @property int $id
 * @property int $user_id
 * @property int $comfort_level_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property-read User $userRelation
 */
class UserAllowedComfortLevel extends Model
{
    protected $fillable = [
        'user_id',
        'comfort_level_id',
    ];

    public function userRelation(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
