<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LostFoundPost;
use App\Models\RecoveryRequest;

class RecoveryRequestController extends Controller
{
    // ==========================================
    // 1. FORM ĐĂNG KÝ NHẬN LẠI ĐỒ ĐÃ NHẶT ĐƯỢC
    // ==========================================
    public function create(LostFoundPost $post)
    {
        if ($post->status !== 'approved' || $post->type !== 'found') {
            abort(404);
        }

        if ($post->user_id == Auth::id()) {
            return redirect()->route('posts.index')
                ->with('error', 'Bạn không thể đăng ký nhận lại đồ của chính mình.');
        }

        return view('recovery.create', compact('post'));
    }

    // ==========================================
    // 2. LƯU YÊU CẦU NHẬN LẠI ĐỒ
    // ==========================================
    public function store(Request $request, LostFoundPost $post)
    {
        if ($post->status !== 'approved' || $post->type !== 'found') {
            abort(404);
        }

        if ($post->user_id == Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'lost_at' => 'nullable|date',
            'lost_location' => 'required|string|max:255',
            'identifying_details' => 'required|string|max:2000',
            'description' => 'nullable|string|max:3000',
            'phone' => 'required|string|max:20',
        ]);

        // Kiểm tra đã gửi yêu cầu chưa
        $exists = RecoveryRequest::where('lost_found_post_id', $post->id)
            ->where('user_id', Auth::id())
            ->where('request_type', 'claim')
            ->exists();

        if ($exists) {
            return back()->with(
                'error',
                'Bạn đã gửi yêu cầu nhận lại món đồ này rồi.'
            );
        }

        RecoveryRequest::create([
            'lost_found_post_id' => $post->id,
            'user_id' => Auth::id(),
            'request_type' => 'claim',
            'status' => 'pending',
            'lost_at' => $validated['lost_at'] ?? null,
            'lost_location' => $validated['lost_location'],
            'identifying_details' => $validated['identifying_details'],
            'description' => $validated['description'] ?? null,
            'phone' => $validated['phone'],
        ]);

        return redirect()->route('posts.index')
            ->with('success', 'Đã gửi yêu cầu nhận lại đồ. Vui lòng chờ quản trị viên xác minh.');
    }

    // ==========================================
    // 3. FORM BÁO ĐÃ NHẶT ĐƯỢC ĐỒ
    // ==========================================
    public function returnCreate(LostFoundPost $post)
    {
        // Chỉ áp dụng cho bài đăng đang tìm đồ mất
        if ($post->status !== 'approved' || $post->type !== 'lost') {
            abort(404);
        }

        // Không cho chủ bài đăng tự báo nhặt được đồ
        if ($post->user_id == Auth::id()) {
            return redirect()->route('posts.index')
                ->with('error', 'Bạn không thể gửi yêu cầu trả đồ cho bài đăng của chính mình.');
        }

        return view('recovery.return', compact('post'));
    }

    // ==========================================
    // 4. LƯU YÊU CẦU BÁO ĐÃ NHẶT ĐƯỢC ĐỒ
    // ==========================================
    public function returnStore(Request $request, LostFoundPost $post)
    {
        if ($post->status !== 'approved' || $post->type !== 'lost') {
            abort(404);
        }

        if ($post->user_id == Auth::id()) {
            abort(403);
        }

        // Kiểm tra dữ liệu biểu mẫu
        $validated = $request->validate([
            'found_at' => 'nullable|date',
            'found_location' => 'required|string|max:255',
            'identifying_details' => 'required|string|max:2000',
            'description' => 'nullable|string|max:3000',
            'phone' => 'required|string|max:20',
        ]);

        // Kiểm tra yêu cầu trùng lặp
        $exists = RecoveryRequest::where('lost_found_post_id', $post->id)
            ->where('user_id', Auth::id())
            ->where('request_type', 'return')
            ->exists();

        if ($exists) {
            return back()->with(
                'error',
                'Bạn đã gửi yêu cầu báo nhặt được món đồ này rồi.'
            );
        }

        // Lưu yêu cầu vào database
        RecoveryRequest::create([
            'lost_found_post_id' => $post->id,
            'user_id' => Auth::id(),
            'request_type' => 'return',
            'status' => 'pending',
            'found_at' => $validated['found_at'] ?? null,
            'found_location' => $validated['found_location'],
            'identifying_details' => $validated['identifying_details'],
            'description' => $validated['description'] ?? null,
            'phone' => $validated['phone'],
        ]);

        return redirect()->route('posts.index')
            ->with(
                'success',
                'Đã gửi yêu cầu trả đồ thành công. Vui lòng chờ quản trị viên xác minh.'
            );
    }
}
