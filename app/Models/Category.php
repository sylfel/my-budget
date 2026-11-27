<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property-read int|null $notes_sum_price
 * @property int $id
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property string $label
 * @property int $credit
 * @property int $extra
 * @property int $recurrent
 * @property string|null $icon
 * @property int $budget_id
 * @property-read Budget|null $budget
 * @property-read Collection<int, Note> $notes
 * @property-read int|null $notes_count
 * @property-read Collection<int, Poste> $postes
 * @property-read int|null $postes_count
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereBudgetId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereCredit($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereExtra($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereLabel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereRecurrent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Category whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 */
#[Fillable(['label', 'credit', 'extra', 'recurrent', 'icon', 'budget_id'])]
class Category extends Model
{
    use HasFactory;

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function postes(): HasMany
    {
        return $this->hasMany(Poste::class);
    }

    public function budget(): HasOne
    {
        return $this->hasOne(Budget::class);
    }
}
