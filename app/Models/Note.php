<?php

namespace App\Models;

use App\Casts\MoneyCast;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Tags\HasTags;
use Spatie\Tags\Tag;

/**
 * @property int $id
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property int $price
 * @property int $year
 * @property int $month
 * @property string|null $label
 * @property int $category_id
 * @property int|null $poste_id
 * @property int $user_id
 * @property-read Category $category
 * @property-read Poste|null $poste
 * @property Collection<int, Tag> $tags
 * @property-read int|null $tags_count
 * @property-read User $user
 * @property-read mixed $year_month
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Note newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Note newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Note query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Note whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Note whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Note whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Note whereLabel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Note whereMonth($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Note wherePosteId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Note wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Note whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Note whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Note whereYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Note withAllTags(\ArrayAccess|\Spatie\Tags\Tag|array|string $tags, ?string $type = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Note withAllTagsOfAnyType($tags)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Note withAnyTags(\ArrayAccess|\Spatie\Tags\Tag|array|string $tags, ?string $type = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Note withAnyTagsOfAnyType($tags)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Note withAnyTagsOfType(array|string $type)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Note withoutTags(\ArrayAccess|\Spatie\Tags\Tag|array|string $tags, ?string $type = null)
 *
 * @mixin \Eloquent
 */
#[Appends(['year_month'])]
class Note extends Model
{
    use HasFactory;
    use HasTags;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = ['label', 'price', 'year', 'month', 'category_id', 'poste_id', 'user_id'];

    // protected $casts = [
    //     'price' => MoneyCast::class,
    // ];

    /**
     * Get the year/month concat
     */
    /**
     * Determine if the user is an administrator.
     */
    protected function yearMonth(): Attribute
    {
        return new Attribute(
            get: fn ($_, $attributes) => sprintf('%04d%02d', $attributes['year'], $attributes['month']),
        );
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function poste(): BelongsTo
    {
        return $this->belongsTo(Poste::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
