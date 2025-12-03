<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'title',
        'description',
        'success_message',
        'notification_emails',
        'telegram_chat_id',
        'telegram_thread_id',
        'is_active',
        'settings',
    ];

    protected $casts = [
        'notification_emails' => 'array',
        'settings' => 'array',
        'is_active' => 'boolean',
    ];

    public function fields()
    {
        return $this->hasMany(FormField::class)->orderBy('order');
    }

    public function submissions()
    {
        return $this->hasMany(FormSubmission::class);
    }
}
