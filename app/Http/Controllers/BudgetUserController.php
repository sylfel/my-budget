<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Budget;
use App\Models\BudgetUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class BudgetUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(BudgetUser $budgetUser)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BudgetUser $budgetUser)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $budget, string $user)
    {
        // check if user is already in this budget
        $budgetUser = BudgetUser::firstWhere('budget_id', $budget)
            ->where('user_id', $user)
            ->firstOrFail();

        // check if current user can update budgetUser
        Gate::authorize('update', $budgetUser);

        // check is there's always one owner
        $role = Role::from($request->input('role'));
        if ($role != Role::OWNER) {
            $nbOwner = BudgetUser::where('budget_id', $budget)
                ->where('role', Role::OWNER)
                ->whereNot('id', $budgetUser->id)
                ->count();

            if ($nbOwner === 0) {
                throw ValidationException::withMessages([
                    'role' => 'Un budget doit avoir au moins un propriétaire.',
                ]);
            }
        }

        // all is fine, save it
        $budgetUser->role = $role;
        $budgetUser->saveOrFail();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $budget, string $user)
    {
        // check if user is already in this budget
        $budgetUser = BudgetUser::firstWhere('budget_id', $budget)
            ->where('user_id', $user)
            ->firstOrFail();

        // check if current user can remove budgetUser
        Gate::authorize('delete', $budgetUser);

        $nbOwner = BudgetUser::where('budget_id', $budget)
            ->where('role', Role::OWNER)
            ->whereNot('id', $budgetUser->id)
            ->count();

        if ($nbOwner === 0) {
            throw ValidationException::withMessages([
                'role' => 'Un budget doit avoir au moins un propriétaire.',
            ]);
        }

        $budgetUser->delete();

    }
}
