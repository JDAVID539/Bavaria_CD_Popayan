<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganigramMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'role',
        'leader_id',
        'photo',
        'group',
        'order',
    ];

    public function leader()
    {
        return $this->belongsTo(self::class, 'leader_id');
    }

    public function subordinates()
    {
        return $this->hasMany(self::class, 'leader_id');
    }
}
