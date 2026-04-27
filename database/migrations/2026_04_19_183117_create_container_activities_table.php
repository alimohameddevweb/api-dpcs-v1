<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('container_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('container_id')
                ->constrained('containers')
                ->onDelete('cascade');
            $table->string('title');
            $table->enum('status', [
                'ACCEPTED', 'DISCHARGED', 'Pending Payment',
                'Amendment', 'PENDING', 'REJECTED',
            ]);
            $table->timestamp('activity_date')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('container_activities');
    }
};
