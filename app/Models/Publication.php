<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publication extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'event_date',
        'image',
        'created_by',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
