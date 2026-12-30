<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** The city's salary, from a month on (App\Models\CitySalary). Empty: the one in config zedville.monthly_salary. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('city_salaries', function (Blueprint $table) {
            $table->id();
            $table->decimal('amount', 10, 2);
            $table->date('from_month')->unique();   // the first day of the first month that is paid at this amount
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('city_salaries');
    }
};
