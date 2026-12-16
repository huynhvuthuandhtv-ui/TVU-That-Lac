<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\LostFoundPost;
use App\Models\RecoveryRequest;

class AdminController extends Controller
{
    // =====================================
    // DANH SÁCH TẤT CẢ BÀI ĐĂNG
    // =====================================
    public function index()
    {
        $posts = LostFoundPost::with(['user', 'category'])
            ->latest()
            ->paginate(10);

        return view('admin.posts.index', compact('posts'));
    }

    // =====================================
    // DUYỆT BÀI ĐĂNG
    // =====================================
    public function approve($id)
    {
        $post = LostFoundPost::findOrFail($id);

        if ($post->status !== 'pending') {
            return back()->with(
                'error',
                'Bài đăng này đã được xử lý!'
            );
        }

        $post->update([
            'status' => 'approved'
        ]);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Đã duyệt bài đăng thành công!');
    }

    // =====================================
    // TỪ CHỐI BÀI ĐĂNG
    // =====================================
    public function reject($id)
    {
        $post = LostFoundPost::findOrFail($id);

        if ($post->status !== 'pending') {
            return back()->with(
                'error',
                'Bài đăng này đã được xử lý!'
            );
        }

        $post->update([
            'status' => 'rejected'
        ]);

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Đã từ chối bài đăng!');
    }

    // =====================================
    // XÓA BÀI ĐĂNG
    // CHỈ ADMIN ĐƯỢC XÓA
    // =====================================
    public function destroy($id)
    {
        abort_unless(
            auth()->check() &&
            auth()->user()->email === 'admin@gmail.com',
            403,
            'Bạn không có quyền xóa bài đăng.'
        );

        DB::transaction(function () use ($id) {

            $post = LostFoundPost::findOrFail($id);

            // Xóa các yêu cầu liên quan
            RecoveryRequest::where(
                'lost_found_post_id',
                $post->id
            )->delete();

            // Xóa bài đăng
            $post->delete();
        });

        return redirect()
            ->route('admin.posts.index')
            ->with('success', 'Đã xóa bài đăng thành công!');
    }

    // =====================================
    // DANH SÁCH YÊU CẦU NHẬN LẠI / TRẢ ĐỒ
    // =====================================
    public function recoveryRequests()
    {
        $requests = RecoveryRequest::with([
                'post',
                'user'
            ])
            ->latest()
            ->paginate(10);

        return view(
            'admin.recovery.index',
            compact('requests')
        );
    }

    // =====================================
    // CHI TIẾT YÊU CẦU
    // =====================================
    public function showRecoveryRequest($id)
    {
        $recoveryRequest = RecoveryRequest::with([
            'post.user',
            'post.category',
            'user'
        ])->findOrFail($id);

        return view(
            'admin.recovery.show',
            compact('recoveryRequest')
        );
    }

    // =====================================
    // DUYỆT YÊU CẦU NHẬN LẠI / TRẢ ĐỒ
    // =====================================
    public function approveRecoveryRequest(Request $request, $id)
    {
        $validated = $request->validate([
            'admin_note' => 'nullable|string|max:2000'
        ]);

        DB::transaction(function () use ($id, $validated) {

            $recovery = RecoveryRequest::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Kiểm tra yêu cầu đã xử lý chưa
            if ($recovery->status !== 'pending') {
                abort(403, 'Yêu cầu này đã được xử lý.');
            }

            // Lấy bài đăng liên quan
            $post = LostFoundPost::whereKey(
                $recovery->lost_found_post_id
            )
                ->lockForUpdate()
                ->firstOrFail();

            // Kiểm tra trạng thái bài đăng
            if ($post->status !== 'approved') {
                abort(
                    403,
                    'Bài đăng này không còn ở trạng thái được duyệt.'
                );
            }

            // Kiểm tra loại yêu cầu
            if ($recovery->request_type === 'return') {

                // Người nhặt được muốn trả đồ
                if ($post->type !== 'lost') {
                    abort(
                        403,
                        'Loại bài đăng không phù hợp với yêu cầu trả đồ.'
                    );
                }

            } elseif ($recovery->request_type === 'claim') {

                // Người mất đồ muốn nhận lại
                if ($post->type !== 'found') {
                    abort(
                        403,
                        'Loại bài đăng không phù hợp với yêu cầu nhận lại đồ.'
                    );
                }

            } else {
                abort(403, 'Loại yêu cầu không hợp lệ.');
            }

            // Duyệt yêu cầu
            $recovery->update([
                'status' => 'approved',
                'admin_note' => $validated['admin_note'] ?? null
            ]);

            // Đánh dấu bài đăng đã giải quyết
            $post->update([
                'status' => 'resolved'
            ]);
        });

        return redirect()
            ->route('admin.recovery-requests.index')
            ->with('success', 'Đã duyệt yêu cầu thành công!');
    }

    // =====================================
    // TỪ CHỐI YÊU CẦU NHẬN LẠI / TRẢ ĐỒ
    // =====================================
    public function rejectRecoveryRequest(Request $request, $id)
    {
        $validated = $request->validate([
            'admin_note' => 'required|string|max:2000'
        ]);

        DB::transaction(function () use ($id, $validated) {

            $recovery = RecoveryRequest::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Kiểm tra yêu cầu đã xử lý chưa
            if ($recovery->status !== 'pending') {
                abort(403, 'Yêu cầu này đã được xử lý.');
            }

            // Từ chối yêu cầu
            $recovery->update([
                'status' => 'rejected',
                'admin_note' => $validated['admin_note']
            ]);
        });

        return redirect()
            ->route('admin.recovery-requests.index')
            ->with('success', 'Đã từ chối yêu cầu thành công!');
    }
}
