<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MediaFile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'folder',
        'title',
        'filename',
        'original_name',
        'path',
        'thumbnail_path',
        'mime_type',
        'file_size',
        'width',
        'height',
        'alt_text',
        'room_type_id',
        'service_id',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'file_size' => 'integer',
        'width' => 'integer',
        'height' => 'integer',
        'sort_order' => 'integer',
    ];

    /**
     * Get the full URL to the file.
     */
    public function getUrlAttribute(): string
    {
        if (str_starts_with($this->path, 'http://') || str_starts_with($this->path, 'https://')) {
            return $this->path;
        }

        return asset($this->path);
    }

    /**
     * Get the full URL to the thumbnail, fallback to main URL.
     */
    public function getThumbUrlAttribute(): string
    {
        if ($this->thumbnail_path) {
            if (str_starts_with($this->thumbnail_path, 'http://') || str_starts_with($this->thumbnail_path, 'https://')) {
                return $this->thumbnail_path;
            }
            return asset($this->thumbnail_path);
        }

        return $this->url;
    }

    /**
     * Format human-readable file size.
     */
    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 0) . ' KB';
        }
        return $bytes . ' B';
    }

    /**
     * Relationship to RoomType
     */
    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    /**
     * Relationship to Service
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Defined standard library folders
     */
    public static function getFolders(): array
    {
        return [
            'hotels/exterior' => 'Ngoại cảnh & Kiến trúc khách sạn',
            'hotels/rooms' => 'Phòng nghỉ & Suites',
            'hotels/lobby' => 'Sảnh đón tiếp & Quầy lễ tân',
            'hotels/bathrooms' => 'Phòng tắm & Bồn tắm cao cấp',
            'hotels/swimming-pool' => 'Hồ bơi vô cực & Bể bơi',
            'hotels/restaurant' => 'Nhà hàng & Ẩm thực khách sạn',
            'hotels/spa' => 'Spa thư giãn & Massage trị liệu',
            'hotels/facilities' => 'Tiện nghi (Gym, Hội nghị, Bar lounge)',
            'services/food' => 'Dịch vụ ăn uống & Room service',
            'services/transport' => 'Dịch vụ xe đưa đón sân bay',
            'services/laundry' => 'Dịch vụ giặt ủi lấy ngay',
            'services/entertainment' => 'Dịch vụ giải trí & Tour tham quan',
            'banners' => 'Banners quảng cáo & Khuyến mãi',
        ];
    }
}
