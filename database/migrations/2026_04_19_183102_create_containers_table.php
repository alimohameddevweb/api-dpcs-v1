<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('containers', function (Blueprint $table) {
            $table->id();
            $table->string('container_no')->unique();
            $table->string('manifest_no')->nullable();
            $table->string('bl_number')->nullable();
            $table->string('vessel_name')->nullable();
            $table->string('voyage_no')->nullable();
            $table->string('berth')->nullable();
            $table->date('arrival_date')->nullable();
            $table->date('departure_date')->nullable();
            $table->string('size')->nullable();
            $table->string('type')->nullable();
            $table->decimal('weight', 10, 2)->nullable();
            $table->string('origin_country')->nullable();
            $table->string('destination')->nullable();
            $table->enum('status', [
                'PENDING', 'ACCEPTED', 'DISCHARGED',
                'IN_YARD', 'DELIVERED', 'REJECTED',
            ])->default('PENDING');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('containers');
    }
};
