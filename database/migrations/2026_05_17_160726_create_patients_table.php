<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();

            // 🧍 Basic Patient Info
            $table->string('full_name');
            $table->string('gender');
            $table->integer('age');

            // 📞 Contact Info
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();

            // 🏥 Medical Info
            $table->text('medical_history')->nullable();
            $table->string('blood_group')->nullable();

            // 🆔 Identification (useful in Kenya hospitals)
            $table->string('national_id')->nullable();
            // 🎂 Personal Details
            $table->date('date_of_birth')->nullable();

            // 📌 System Fields
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
