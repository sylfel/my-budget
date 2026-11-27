<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 * @property int $budget_id
 * @property int $user_id
 * @property string $role
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BudgetUser newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BudgetUser newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BudgetUser query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BudgetUser whereBudgetId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BudgetUser whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BudgetUser whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BudgetUser whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BudgetUser whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BudgetUser whereUserId($value)
 *
 * @mixin \Eloquent
 */
class BudgetUser extends Model
{
    protected $table = 'budget_user';
}
