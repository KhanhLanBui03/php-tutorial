<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'is_completed',
    ];

    /**
     * Một task thuộc về một user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
