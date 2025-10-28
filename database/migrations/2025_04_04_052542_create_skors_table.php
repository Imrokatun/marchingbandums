<?php

use App\Models\category;
use App\Models\peserta;
use App\Models\rate;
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
        Schema::create('skor', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(peserta::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(rate::class)->constrained()->onDelete('cascade');
            $table->float('skor')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skor');
    }
};
