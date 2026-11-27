<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Http\Requests\UpdateBudgetRequest;
use App\Models\Budget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;

class BudgetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return [];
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
    public function show(Budget $budget)
    {
        Gate::authorize('view', $budget);

        return Inertia::render('budget/Budget', [
            'budget' => $budget,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Budget $budget)
    {
        Gate::authorize('view', $budget);

        return Inertia::render('budget/Edit', [
            'budget' => $budget,
            'users' => $budget->users()->withPivot('role')->get(),
            'categories' => $budget->categories()->get(),
            'roles' => Role::cases(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBudgetRequest $request, Budget $budget)
    {
        Gate::authorize('update', $budget);

        $validated = $request->validated();
        $budget->update($validated);

        return to_route('budget', ['budget' => $budget]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Budget $budget)
    {
        //
    }
}
