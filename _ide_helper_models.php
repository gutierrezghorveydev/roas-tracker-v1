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
 * @property string $hash
 * @property string $file_name
 * @property int $rows_processed
 * @property int $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProcessedFile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProcessedFile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProcessedFile query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProcessedFile whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProcessedFile whereFileName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProcessedFile whereHash($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProcessedFile whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProcessedFile whereRowsProcessed($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProcessedFile whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProcessedFile whereUserId($value)
 */
	class ProcessedFile extends \Eloquent {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $campaign_name
 * @property string $date
 * @property numeric $spend
 * @property numeric|null $revenue
 * @property int $clicks
 * @property int $impressions
 * @property int|null $conversions
 * @property numeric $roas
 * @property numeric $cpa
 * @property numeric $ctr
 * @property string $currency
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereCampaignName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereClicks($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereConversions($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereCpa($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereCtr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereImpressions($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereRevenue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereRoas($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereSpend($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Transaction whereUpdatedAt($value)
 */
	class Transaction extends \Eloquent {}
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

