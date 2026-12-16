<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recovery_requests', function (Blueprint $table) {
            $table->id();

            // Bài đăng mà sinh viên muốn nhận lại
            $table->foreignId('lost_found_post_id')
                ->constrained('lost_found_posts')
                ->cascadeOnDelete();

            // Người gửi yêu cầu
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Thời gian bị mất đồ
            $table->dateTime('lost_at')->nullable();

            // Địa điểm bị mất
            $table->string('lost_location');

            // Đặc điểm nhận dạng
            $table->text('identifying_details');

            // Mô tả bổ sung
            $table->text('description')->nullable();

            // Số điện thoại liên hệ
            $table->string('phone', 20);

            // Trạng thái yêu cầu
            $table->enum('status', [
                'pending',
                'approved',
                'rejected'
            ])->default('pending');

            // Ghi chú của quản trị viên
            $table->text('admin_note')->nullable();

            $table->timestamps();

            // Một người không gửi nhiều yêu cầu cho cùng một bài
            $table->unique(
                ['lost_found_post_id', 'user_id'],
                'unique_recovery_request'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recovery_requests');
    }
};
