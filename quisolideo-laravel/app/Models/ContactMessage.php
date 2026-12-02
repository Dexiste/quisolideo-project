<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'name',
        'email',
        'message',
        'read_flag',
    ];

    public function replies()
    {
        return $this->hasMany(ContactMessageReply::class)->orderBy('created_at');
    }
}
