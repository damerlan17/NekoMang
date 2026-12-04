<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Library extends Model
{
    protected $table = 'libraries';

    public const STATUSES = [
        'reading' => 'Читаю',
        'planned' => 'В планах',
        'completed' => 'Прочитано',
        'on_hold' => 'Отложено',
        'dropped' => 'Брошено',
    ];

    protected $fillable = [
        'user_id',
        'manga_id',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function manga(): BelongsTo
    {
        return $this->belongsTo(Manga::class);
    }
}
