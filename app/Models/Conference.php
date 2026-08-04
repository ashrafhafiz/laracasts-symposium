<?php

namespace App\Models;

use Database\Factories\ConferenceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Conference extends Model
{
    /** @use HasFactory<ConferenceFactory> */
    use HasFactory;

    protected $guarded = ['id'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'cfp_start_date' => 'date',
            'cfp_end_date' => 'date',
        ];
    }

    public function favoritedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites', 'conference_id', 'user_id');
    }

    public function isFavoritedBy(User $user): bool
    {
        return $this->favoritedByUsers()->where('user_id', $user->id)->exists();
    }

    public function toggleFavorite(User $user): void
    {
        if ($this->isFavoritedBy($user)) {
            $this->favoritedByUsers()->detach($user->id);
        } else {
            $this->favoritedByUsers()->attach($user->id);
        }
    }
}
