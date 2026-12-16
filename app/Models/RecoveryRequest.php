<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecoveryRequest extends Model
{
    protected $fillable = [
        'lost_found_post_id',
        'user_id',
        'request_type',

        // Thông tin người bị mất
        'lost_at',
        'lost_location',
        'identifying_details',

        // Thông tin người nhặt được
        'found_at',
        'found_location',

        // Thông tin chung
        'description',
        'phone',
        'status',
        'admin_note',
    ];

    protected $casts = [
        'lost_at' => 'date',
        'found_at' => 'date',
    ];

    // Bài đăng liên quan
    public function post()
    {
        return $this->belongsTo(
            LostFoundPost::class,
            'lost_found_post_id'
        );
    }

    // Người gửi yêu cầu
    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }
}
