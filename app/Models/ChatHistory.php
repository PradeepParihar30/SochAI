<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatHistory extends Model
{
    protected $table = 'chat_histories'; // ← explicit table name

    protected $fillable = [
        'user_id',
        'session_id',
        'title',
        'messages',
        'last_active_at',
    ];

    protected $casts = [
        'messages'       => 'array',
        'last_active_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Add to ChatHistory model
public function getRelativeTimeAttribute(): string
{
    $diff = now()->diffInSeconds($this->last_active_at, false); // negative = past
    $abs  = abs($diff);

    if ($abs < 60)   return 'Just now';
    if ($abs < 3600) return (int)($abs / 60)  . 'm ago';
    if ($abs < 86400)return (int)($abs / 3600) . 'h ago';
    return (int)($abs / 86400) . 'd ago';
}

    public static function generateTitle(string $message): string
    {
        return strlen($message) > 50
            ? substr($message, 0, 50) . '…'
            : $message;
    }

    public static function detectSubject(string $message): string
    {
        $msg = strtolower($message);
        if (preg_match('/\b(math|equation|algebra|calculus|geometry|trigonometry)\b/', $msg)) return 'Math';
        if (preg_match('/\b(physics|chemistry|biology|science|atom|cell)\b/', $msg))         return 'Science';
        if (preg_match('/\b(history|war|revolution|ancient|empire)\b/', $msg))               return 'History';
        if (preg_match('/\b(python|javascript|php|code|function|laravel|html|css)\b/', $msg)) return 'Coding';
        if (preg_match('/\b(english|essay|grammar|writing|literature)\b/', $msg))            return 'English';
        return 'General';
    }
}