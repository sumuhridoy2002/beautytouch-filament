<?php

namespace App\Models;

use App\Enums\BannerStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image',
        'link',
        'sort_order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => BannerStatus::class,
            'sort_order' => 'integer',
        ];
    }
}
