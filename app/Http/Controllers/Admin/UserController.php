<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AdminDashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display a listing of registered users / accounts in the database.
     */
    public function index(Request $request): View
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('id', $search);
            });
        }

        if ($request->filled('role')) {
            if ($request->role === 'admin') {
                $query->where('role', User::ROLE_ADMIN);
            } else {
                $query->where(function ($q) {
                    $q->where('role', '!=', User::ROLE_ADMIN)
                        ->orWhereNull('role');
                });
            }
        }

        $users = $query->latest('id')->paginate(15)->withQueryString();

        $stats = [
            'total' => User::count(),
            'admins' => User::where('role', User::ROLE_ADMIN)->count(),
            'customers' => User::where(function ($q) {
                $q->where('role', '!=', User::ROLE_ADMIN)
                    ->orWhereNull('role');
            })->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * Delete a single user account from the database.
     */
    public function destroy(int $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        // Chặn không cho tự xóa tài khoản của chính mình
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Không thể tự xóa tài khoản của chính bạn đang đăng nhập!');
        }

        // Chặn không cho xóa nếu đây là Admin duy nhất
        if ($user->isAdmin() && User::where('role', User::ROLE_ADMIN)->count() <= 1) {
            return back()->with('error', 'Không thể xóa Quản trị viên duy nhất của hệ thống!');
        }

        $deletedEmail = $user->email;
        $user->delete();

        return back()->with('success', "Đã xóa thành công tài khoản [{$deletedEmail}] khỏi cơ sở dữ liệu!");
    }

    /**
     * Clean all non-admin accounts from the database.
     */
    public function cleanNonAdmin(Request $request): RedirectResponse
    {
        $nonAdminCount = User::where(function ($q) {
            $q->where('role', '!=', User::ROLE_ADMIN)
                ->orWhereNull('role');
        })->where('id', '!=', auth()->id())->count();

        if ($nonAdminCount === 0) {
            return back()->with('info', 'Hiện tại không có tài khoản khách nào để dọn dẹp.');
        }

        User::where(function ($q) {
            $q->where('role', '!=', User::ROLE_ADMIN)
                ->orWhereNull('role');
        })->where('id', '!=', auth()->id())->delete();

        return back()->with('success', "Đã dọn dẹp thành công {$nonAdminCount} tài khoản khách/thử nghiệm! Tài khoản Quản trị viên (Admin) được giữ lại an toàn tuyệt đối.");
    }

    /**
     * Update user role (promote to Admin or demote to Customer).
     */
    public function updateRole(Request $request, int $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Không thể thay đổi quyền hạn của chính bạn!');
        }

        $validated = $request->validate([
            'role' => 'required|in:admin,customer,user',
        ]);

        if ($user->isAdmin() && $validated['role'] !== User::ROLE_ADMIN && User::where('role', User::ROLE_ADMIN)->count() <= 1) {
            return back()->with('error', 'Không thể hạ quyền Quản trị viên duy nhất của hệ thống!');
        }

        $user->update(['role' => $validated['role']]);

        $roleLabel = $validated['role'] === User::ROLE_ADMIN ? 'Quản trị viên (Admin)' : 'Khách hàng';

        return back()->with('success', "Đã cập nhật vai trò của tài khoản [{$user->email}] thành {$roleLabel}!");
    }

    /**
     * Promote an existing user/customer account to Admin directly by email.
     */
    public function promoteByEmail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', trim((string) $validated['email']))->first();
        if (! $user) {
            return back()->with('error', 'Không tìm thấy tài khoản nào đăng ký bằng email ['.$validated['email'].'].');
        }

        if ($user->isAdmin()) {
            return back()->with('info', "Tài khoản [{$user->email}] hiện đã có quyền Quản trị viên (Admin) rồi.");
        }

        $user->update(['role' => User::ROLE_ADMIN]);

        return back()->with('success', "Đã nâng phân quyền tài khoản [{$user->email}] từ Khách hàng lên Quản trị viên (Admin) thành công!");
    }

    /**
     * Display a database overview of all tables and row counts.
     */
    public function databaseOverview(AdminDashboardService $dashboardService): View
    {
        $dbOverview = $dashboardService->getDatabaseOverviewData();

        return view('admin.database.index', [
            'tables' => $dbOverview['tables'],
            'dbConfig' => $dbOverview,
        ]);
    }
}
