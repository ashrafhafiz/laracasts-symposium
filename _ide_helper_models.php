<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property string $title
 * @property string $location
 * @property string $description
 * @property string $url
 * @property string $start_date
 * @property string $end_date
 * @property string $cfp_start_date
 * @property string $cfp_end_date
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Database\Factories\ConferenceFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conference newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conference newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conference query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conference whereCfpEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conference whereCfpStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conference whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conference whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conference whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conference whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conference whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conference whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conference whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conference whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Conference whereUrl($value)
 */
	class Conference extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string|null $length
 * @property string $type
 * @property string|null $abstract
 * @property string|null $organizer_notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $auther
 * @method static \Database\Factories\TalkFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Talk newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Talk newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Talk query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Talk whereAbstract($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Talk whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Talk whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Talk whereLength($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Talk whereOrganizerNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Talk whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Talk whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Talk whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Talk whereUserId($value)
 */
	class Talk extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Talk> $talks
 * @property-read int|null $talks_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}

