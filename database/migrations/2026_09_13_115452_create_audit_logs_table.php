<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            // Người thực hiện hành động
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Hành động: created, updated, approved, rejected...
            $table->string('action');

            // Đối tượng bị tác động
            // Ví dụ: LeaveRequest, User, Workflow
            $table->string('target_type')->nullable();

            // ID của đối tượng
            $table->unsignedBigInteger('target_id')->nullable();

            // Mô tả
            $table->text('description')->nullable();

            // Dữ liệu trước khi thay đổi
            $table->json('old_values')->nullable();

            // Dữ liệu sau khi thay đổi
            $table->json('new_values')->nullable();

            $table->timestamps();

            // Tối ưu tìm kiếm
            $table->index(['target_type', 'target_id']);
            $table->index('action');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};