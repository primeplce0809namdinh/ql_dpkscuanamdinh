<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RefundRequest extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'Pending';
    public const STATUS_APPROVED = 'Approved';
    public const STATUS_COMPLETED = 'Completed';
    public const STATUS_REJECTED = 'Rejected';

    protected $fillable = [
        'user_id',
        'reservation_id',
        'invoice_id',
        'requested_amount',
        'approved_amount',
        'refund_method',
        'bank_name',
        'bank_account_number',
        'bank_account_holder',
        'reason',
        'status',
        'admin_note',
        'processed_by',
        'processed_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'requested_amount' => 'float',
            'approved_amount' => 'float',
            'processed_at' => 'datetime',
        ];
    }

    /**
     * Ensure the refund_requests table exists if migrations have not run yet.
     */
    public static function ensureTable(): void
    {
        try {
            if (Schema::hasTable('refund_requests') || ! Schema::hasTable('reservations')) {
                return;
            }

            Schema::create('refund_requests', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('reservation_id')->constrained()->cascadeOnDelete();
                $table->foreignId('invoice_id')->nullable()->constrained()->nullOnDelete();
                $table->decimal('requested_amount', 15, 2)->default(0);
                $table->decimal('approved_amount', 15, 2)->nullable();
                $table->string('refund_method', 20)->default('bank');
                $table->string('bank_name', 120)->nullable();
                $table->string('bank_account_number', 50)->nullable();
                $table->string('bank_account_holder', 120)->nullable();
                $table->text('reason');
                $table->string('status', 20)->default(self::STATUS_PENDING);
                $table->text('admin_note')->nullable();
                $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('processed_at')->nullable();
                $table->timestamps();
            });
        } catch (\Throwable $e) {
            // Avoid blocking requests when schema changes are unavailable
        }
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Get human-readable Vietnamese badge label and color classes for status.
     *
     * @return array{label: string, badge_class: string}
     */
    public function getStatusBadgeAttribute(): array
    {
        return match ($this->status) {
            self::STATUS_APPROVED => [
                'label' => 'Đã duyệt hoàn tiền',
                'badge_class' => 'bg-blue-100 text-blue-800',
            ],
            self::STATUS_COMPLETED => [
                'label' => 'Đã chuyển hoàn',
                'badge_class' => 'bg-emerald-100 text-emerald-800',
            ],
            self::STATUS_REJECTED => [
                'label' => 'Từ chối',
                'badge_class' => 'bg-rose-100 text-rose-800',
            ],
            default => [
                'label' => 'Chờ duyệt hoàn tiền',
                'badge_class' => 'bg-amber-100 text-amber-800',
            ],
        };
    }
}
