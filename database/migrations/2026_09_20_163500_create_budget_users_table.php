<?php

use App\Enums\Role;
use App\Models\Budget;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('budget_user')) {
            Schema::create('budget_user', function (Blueprint $table) {
                $table->id();
                $table->timestamps();
                $table->foreignIdFor(Budget::class)->constrained()->onDelete('cascade');
                $table->foreignIdFor(User::class)->constrained()->onDelete('cascade');
                $table->enum('role', Role::cases());
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_users');
    }
};
