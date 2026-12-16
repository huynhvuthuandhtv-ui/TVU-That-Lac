<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LostFoundPost;
use App\Models\Category;

class PostController extends Controller
{
    // Danh sách bài đăng và tìm kiếm
    public function index(Request $request)
    {
        $query = LostFoundPost::with(['user', 'category'])
            ->where('status', 'approved');

        // Tìm kiếm
        if ($request->filled('q')) {
            $keyword = $request->input('q');

            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhere('location', 'like', "%{$keyword}%");
            });
        }

        // Lọc danh mục
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Lọc loại tin
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $posts = $query->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('posts.index', compact('posts', 'categories'));
    }

    // Hiển thị trang đăng tin
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('posts.create', compact('categories'));
    }

    // Xử lý đăng tin
    public function store(Request $request)
    {
        // Kiểm tra dữ liệu
        $validated = $request->validate([
            'type' => 'required|in:lost,found',
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'event_date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // Lưu hình ảnh
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('posts', 'public');
        }

        // Lấy ID người dùng đang đăng nhập
        $validated['user_id'] = $request->user()->id;

        // Chờ quản trị viên duyệt
        $validated['status'] = 'pending';

        // Lưu vào cơ sở dữ liệu
        LostFoundPost::create($validated);

        // Thông báo thành công
        return redirect()
            ->route('posts.create')
            ->with('success', 'Đăng tin thành công! Tin của bạn đang chờ quản trị viên duyệt.');
    }

    // Hiển thị chi tiết bài đăng
    public function show(LostFoundPost $post)
    {
        // Chỉ hiển thị bài đăng đã được duyệt
        abort_unless($post->status === 'approved', 404);

        // Lấy thông tin người đăng và danh mục
        $post->load(['user', 'category']);

        // Hiển thị giao diện chi tiết
        return view('posts.show', compact('post'));
    }
}
