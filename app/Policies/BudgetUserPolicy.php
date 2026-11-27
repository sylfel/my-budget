<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\BudgetUser;
use App\Models\User;

class BudgetUserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, BudgetUser $budgetUser): bool
    {
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, BudgetUser $budgetUser): bool
    {
        return BudgetUser::where('user_id', $user->id)
            ->where('budget_id', $budgetUser->budget_id)
            ->whereIn('role', [Role::OWNER])
            ->exists();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, BudgetUser $budgetUser): bool
    {
        return BudgetUser::where('user_id', $user->id)
            ->where('budget_id', $budgetUser->budget_id)
            ->whereIn('role', [Role::OWNER])
            ->exists();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, BudgetUser $budgetUser): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, BudgetUser $budgetUser): bool
    {
        return false;
    }
}
