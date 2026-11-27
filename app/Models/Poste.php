<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property string $label
 * @property int $category_id
 * @property-read Category $category
 * @property-read Collection<int, Note> $notes
 * @property-read int|null $notes_count
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poste newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poste newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poste query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poste whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poste whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poste whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poste whereLabel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Poste whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 */
class Poste extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = ['label', 'category_id'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }
}
