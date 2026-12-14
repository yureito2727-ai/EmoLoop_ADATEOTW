<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class TaiKhoanController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate(['q' => 'nullable|string|max:100']);
        $q = trim($data['q'] ?? '');

        $ds = User::withCount('donHangs')
            ->with('maGiams')
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('so_dien_thoai', 'like', "%{$q}%");

                if (ctype_digit($q)) {
                    $w->orWhere('id', (int) $q);
                }
            }))
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.tai-khoan.index', compact('ds', 'q'));
    }

    public function doiVaiTro(Request $request, User $user)
    {
        $data = $request->validate(['vai_tro' => 'required|in:user,admin']);

        // Không cho tự đổi vai trò của chính mình, tránh mất quyền quản trị
        if ($user->id === auth()->id()) {
            return back()->with('loi', 'Bạn không thể đổi vai trò của chính mình.');
        }

        $user->vai_tro = $data['vai_tro'];
        $user->save();

        return back()->with('ok', 'Đã đổi vai trò của ' . $user->name . '.');
    }
}
