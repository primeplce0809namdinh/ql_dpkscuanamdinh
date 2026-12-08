<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Schema;

#[Fillable([
    'name',
    'email',
    'google_id',
    'password',
    'role',
    'avatar',
    'phone',
    'date_of_birth',
    'gender',
    'cccd',
    'address',
    'payment_method_type',
    'bank_name',
    'bank_account_number',
    'bank_account_holder',
    'wallet_balance',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Profile detail columns that may be queried or saved.
     *
     * @var array<int, string>
     */
    public const PROFILE_DETAIL_FIELDS = [
        'phone',
        'date_of_birth',
        'gender',
        'cccd',
        'address',
        'payment_method_type',
        'bank_name',
        'bank_account_number',
        'bank_account_holder',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'date_of_birth' => 'date',
            'password' => 'hashed',
            'wallet_balance' => 'float',
        ];
    }

    public const ROLE_ADMIN = 'admin';
    public const ROLE_CUSTOMER = 'customer';
    public const ROLE_USER = 'user';

    private ?array $cachedLoyaltyStats = null;

    /**
     * Ensure extended user profile columns exist in the active database table.
     */
    public static function ensureProfileColumns(): void
    {
        try {
            if (! Schema::hasTable('users')) {
                return;
            }

            $allProfileColumns = array_merge(['avatar', 'google_id', 'wallet_balance'], self::PROFILE_DETAIL_FIELDS);
            $missingColumns = array_filter(
                $allProfileColumns,
                static fn (string $column): bool => ! Schema::hasColumn('users', $column)
            );

            if (empty($missingColumns)) {
                return;
            }

            Schema::table('users', function (Blueprint $table) use ($missingColumns) {
                if (in_array('avatar', $missingColumns, true)) {
                    $table->string('avatar')->nullable()->after('email');
                }
                if (in_array('google_id', $missingColumns, true)) {
                    $table->string('google_id', 100)->nullable()->after('email');
                }
                if (in_array('wallet_balance', $missingColumns, true)) {
                    $table->decimal('wallet_balance', 15, 2)->default(0)->after('email');
                }
                if (in_array('phone', $missingColumns, true)) {
                    $table->string('phone', 20)->nullable()->after('email');
                }
                if (in_array('date_of_birth', $missingColumns, true)) {
                    $table->date('date_of_birth')->nullable()->after('phone');
                }
                if (in_array('gender', $missingColumns, true)) {
                    $table->string('gender', 20)->nullable()->after('date_of_birth');
                }
                if (in_array('cccd', $missingColumns, true)) {
                    $table->string('cccd', 20)->nullable()->after('gender');
                }
                if (in_array('address', $missingColumns, true)) {
                    $table->string('address', 500)->nullable()->after('cccd');
                }
                if (in_array('payment_method_type', $missingColumns, true)) {
                    $table->string('payment_method_type', 20)->nullable()->after('address');
                }
                if (in_array('bank_name', $missingColumns, true)) {
                    $table->string('bank_name', 120)->nullable()->after('payment_method_type');
                }
                if (in_array('bank_account_number', $missingColumns, true)) {
                    $table->string('bank_account_number', 50)->nullable()->after('bank_name');
                }
                if (in_array('bank_account_holder', $missingColumns, true)) {
                    $table->string('bank_account_holder', 120)->nullable()->after('bank_account_number');
                }
            });
        } catch (\Throwable $e) {
            // Avoid blocking requests if schema alteration is unavailable
        }
    }

    /**
     * Lấy đường dẫn ảnh đại diện của người dùng theo đúng cột avatar trong DB.
     */
    public function getAvatarUrlAttribute(): ?string
    {
        $raw = trim((string) ($this->attributes['avatar'] ?? ''));
        if ($raw === '') {
            return null;
        }

        if (str_starts_with($raw, 'data:image/') || str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }

        $relativePath = ltrim($raw, '/');
        $fullPath = public_path($relativePath);
        if (is_file($fullPath)) {
            $version = @filemtime($fullPath) ?: time();

            return asset($relativePath) . '?v=' . $version;
        }

        return null;
    }

    /**
     * Get human-readable Vietnamese label for user gender.
     */
    public function getGenderLabelAttribute(): string
    {
        return match ($this->gender) {
            'male' => 'Nam',
            'female' => 'Nữ',
            'other' => 'Khác',
            default => 'Chưa cập nhật',
        };
    }

    /**
     * Return masked bank account or card number for safe summary display.
     */
    public function getMaskedBankAccountAttribute(): ?string
    {
        $raw = preg_replace('/\s+/', '', (string) ($this->bank_account_number ?? ''));
        if ($raw === '') {
            return null;
        }

        if (strlen($raw) <= 4) {
            return $raw;
        }

        return '•••• ' . substr($raw, -4);
    }

    /**
     * Calculate profile completion percentage across key member details.
     */
    public function getProfileCompletionAttribute(): int
    {
        $checkpoints = [
            ! empty($this->name),
            ! empty($this->email),
            ! empty($this->phone),
            ! empty($this->date_of_birth),
            ! empty($this->gender),
            ! empty($this->cccd),
            ! empty($this->address),
            ! empty($this->bank_name) && ! empty($this->bank_account_number),
        ];

        $completed = count(array_filter($checkpoints));

        return (int) round(($completed / count($checkpoints)) * 100);
    }

    /**
     * Return loyalty tier metadata, points, and booking progress for this user.
     *
     * @return array{
     *     bookings: int,
     *     points: int,
     *     tier_key: string,
     *     tier_name: string,
     *     priority_label: string,
     *     next_tier_name: ?string,
     *     remaining_to_next: int,
     *     banner_gradient: string,
     *     medal_bg: string,
     *     badge_accent: string
     * }
     */
    public function getLoyaltyStats(): array
    {
        if ($this->cachedLoyaltyStats !== null) {
            return $this->cachedLoyaltyStats;
        }

        $bookings = 0;
        try {
            if (Schema::hasTable('reservations')) {
                $hasReservationUserId = Schema::hasColumn('reservations', 'user_id');
                $bookings = Reservation::query()
                    ->where('status', '!=', 'Canceled')
                    ->where(function ($query) use ($hasReservationUserId): void {
                        if ($hasReservationUserId) {
                            $query->where('user_id', $this->id);
                        }
                        $query->orWhereHas('guest', function ($guestQuery): void {
                            $guestQuery->where('email', $this->email);
                        });
                    })
                    ->count();
            }
        } catch (\Throwable $e) {
            $bookings = 0;
        }

        $points = $bookings * 250;

        if ($bookings >= 10) {
            $tier = [
                'tier_key' => 'platinum',
                'tier_name' => 'Bạch Kim',
                'priority_label' => 'Thành viên Bạch Kim Priority',
                'next_tier_name' => null,
                'remaining_to_next' => 0,
                'banner_gradient' => 'linear-gradient(135deg, #334155 0%, #1e293b 55%, #0f172a 100%)',
                'medal_bg' => 'rgba(226, 232, 240, 0.22)',
                'badge_accent' => '#e2e8f0',
            ];
        } elseif ($bookings >= 5) {
            $tier = [
                'tier_key' => 'gold',
                'tier_name' => 'Vàng',
                'priority_label' => 'Thành viên Vàng Priority',
                'next_tier_name' => 'Bạch Kim Priority',
                'remaining_to_next' => 10 - $bookings,
                'banner_gradient' => 'linear-gradient(135deg, #d97706 0%, #b45309 55%, #92400e 100%)',
                'medal_bg' => 'rgba(254, 243, 199, 0.25)',
                'badge_accent' => '#fef08a',
            ];
        } elseif ($bookings >= 2) {
            $tier = [
                'tier_key' => 'silver',
                'tier_name' => 'Bạc',
                'priority_label' => 'Thành viên Bạc Priority',
                'next_tier_name' => 'Vàng Priority',
                'remaining_to_next' => 5 - $bookings,
                'banner_gradient' => 'linear-gradient(135deg, #94a3b8 0%, #64748b 55%, #475569 100%)',
                'medal_bg' => 'rgba(241, 245, 249, 0.25)',
                'badge_accent' => '#f8fafc',
            ];
        } else {
            $tier = [
                'tier_key' => 'bronze',
                'tier_name' => 'Đồng',
                'priority_label' => 'Thành viên Đồng Priority',
                'next_tier_name' => 'Bạc Priority',
                'remaining_to_next' => 2 - $bookings,
                'banner_gradient' => 'linear-gradient(135deg, #be8a5e 0%, #a47147 55%, #845430 100%)',
                'medal_bg' => 'rgba(255, 247, 237, 0.24)',
                'badge_accent' => '#fde68a',
            ];
        }

        $this->cachedLoyaltyStats = array_merge([
            'bookings' => $bookings,
            'points' => $points,
            'wallet_balance' => (float) ($this->wallet_balance ?? 0),
        ], $tier);

        return $this->cachedLoyaltyStats;
    }

    /**
     * Check if the user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Check if the user is a customer.
     */
    public function isCustomer(): bool
    {
        return $this->role === self::ROLE_CUSTOMER || $this->role === self::ROLE_USER || empty($this->role);
    }
}
