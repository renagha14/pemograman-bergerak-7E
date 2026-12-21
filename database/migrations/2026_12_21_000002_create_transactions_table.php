<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->string('code')->unique();
        $table->date('transaction_date');
        $table->enum('type', ['income', 'expense']);
        $table->decimal('amount', 16, 2);
        $table->text('description');
        $table->string('fund_source');
        $table->string('budget_field');
        $table->string('activity')->nullable();
        $table->string('recipient')->nullable();
        $table->string('attachment')->nullable();
        $table->enum('status', ['draft', 'submitted', 'approved', 'rejected', 'returned'])->default('draft');
        $table->foreignId('submitted_by')->constrained('users');
        $table->foreignId('verified_by')->nullable()->constrained('users');
        $table->timestamp('verified_at')->nullable();
        $table->text('verification_note')->nullable();
        $table->timestamps();
    });
    }
    public function down(): void { Schema::dropIfExists('transactions'); }
};
