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
        Schema::create('workflow_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('workflow_id')->nullable(); 
            $table->foreign('workflow_id')->references('id')->on('workflows'); 
            $table->unsignedBigInteger('position_id')->nullable(); 
            $table->foreign('position_id')->references('id')->on('positions'); 
            $table->integer('order_by');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workflow_details');
    }
};
