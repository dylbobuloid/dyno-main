<?php

use App\Models\ClimbingCentre;
use App\Models\User;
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
        Schema::create('climbs', function (Blueprint $table) {
            $table->id();
            $table->string('grade', 100);
            $table->string('style', 100);
            $table->text('notes');
            $table->string('fileName');
            $table->foreignIdFor(User::class);
            $table->foreignIdFor(ClimbingCentre::class);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('climbs');
    }
};
