<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        User::ensureProfileColumns();
        $user = $request->user();
        $bookingCount = 0;
        try {
            $bookingCount = \App\Models\Reservation::query()
                ->where(function ($q) use ($user) {
                    if (Schema::hasColumn('reservations', 'user_id')) {
                        $q->where('user_id', $user->id);
                    }
                    $q->orWhereHas('guest', function ($g) use ($user) {
                        $g->where('email', $user->email);
                    });
                })->count();
        } catch (\Throwable $e) {
            $bookingCount = 0;
        }

        return view('profile.edit', [
            'user' => $user,
            'bookingCount' => $bookingCount,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        User::ensureProfileColumns();
        $user = $request->user();
        $validated = $request->safe()->only(array_merge(['name', 'email'], User::PROFILE_DETAIL_FIELDS));

        if (isset($validated['bank_account_holder'])) {
            $validated['bank_account_holder'] = mb_strtoupper(trim((string) $validated['bank_account_holder']), 'UTF-8');
        }
        if (isset($validated['cccd'])) {
            $validated['cccd'] = preg_replace('/\s+/', '', (string) $validated['cccd']);
        }
        if (isset($validated['phone'])) {
            $validated['phone'] = trim((string) $validated['phone']);
        }
        if (isset($validated['address'])) {
            $validated['address'] = trim((string) $validated['address']);
        }
        if (isset($validated['bank_name'])) {
            $validated['bank_name'] = trim((string) $validated['bank_name']);
        }
        if (isset($validated['bank_account_number'])) {
            $validated['bank_account_number'] = trim((string) $validated['bank_account_number']);
        }

        // Chỉ gán những cột đã có trong DB để đảm bảo an toàn khi chưa chạy migrate
        $fillablePayload = [];
        foreach ($validated as $column => $value) {
            if (in_array($column, ['name', 'email'], true) || Schema::hasColumn('users', $column)) {
                $fillablePayload[$column] = $value !== '' ? $value : null;
            }
        }
        $fillablePayload['name'] = $validated['name'];
        $fillablePayload['email'] = $validated['email'];

        $user->fill($fillablePayload);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // Xử lý xóa ảnh đại diện nếu người dùng bấm bỏ ảnh
        if ($request->boolean('remove_avatar')) {
            $this->deleteUserAvatarFiles($user);
            if (Schema::hasColumn('users', 'avatar')) {
                $user->avatar = null;
            }
        }

        // Xử lý tải ảnh đại diện mới (tạo tên file duy nhất để tránh cache trình duyệt và trùng ID giữa các môi trường)
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
            $filename = 'avatar_' . $user->id . '_' . time() . '_' . Str::lower(Str::random(6)) . '.' . $ext;
            $uploadDir = public_path('uploads/avatars');

            File::ensureDirectoryExists($uploadDir);
            $this->deleteUserAvatarFiles($user);

            $file->move($uploadDir, $filename);

            if (Schema::hasColumn('users', 'avatar')) {
                $user->avatar = "uploads/avatars/{$filename}";
            }
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Remove old avatar files owned by the given user.
     */
    private function deleteUserAvatarFiles(User $user): void
    {
        $storedPath = ltrim((string) ($user->getOriginal('avatar') ?? $user->avatar ?? ''), '/');
        if ($storedPath !== '' && str_starts_with($storedPath, 'uploads/avatars/')) {
            $fullStoredPath = public_path($storedPath);
            if (is_file($fullStoredPath)) {
                @unlink($fullStoredPath);
            }
        }

        $matches = glob(public_path("uploads/avatars/avatar_{$user->id}_*"));
        if (is_array($matches)) {
            foreach ($matches as $filePath) {
                if (is_file($filePath)) {
                    @unlink($filePath);
                }
            }
        }

        foreach (['jpg', 'jpeg', 'png', 'webp', 'gif'] as $oldExt) {
            $legacyPath = public_path("uploads/avatars/avatar_{$user->id}.{$oldExt}");
            if (is_file($legacyPath)) {
                @unlink($legacyPath);
            }
        }
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
