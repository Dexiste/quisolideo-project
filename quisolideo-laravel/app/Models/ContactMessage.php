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

    public function getBodyTextAttribute(): string
    {
        $text = (string) $this->message;
        $clean = preg_replace('/^\s*Objet\s*:\s*.+\R+/u', '', $text);

        return trim($clean ?? $text);
    }

    public function getSubjectLineAttribute(): ?string
    {
        if (preg_match('/^\s*Objet\s*:\s*(.+)$/mu', (string) $this->message, $matches)) {
            return trim($matches[1]);
        }

        return null;
    }
}
