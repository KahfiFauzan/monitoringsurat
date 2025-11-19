<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtpCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'user_id',
        'code',
        'type',
        'is_used',
        'expires_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_used' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function generate(string $email, ?int $userId, string $type, int $minutes = 5): self
    {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        return static::create([
            'email' => $email,
            'user_id' => $userId,
            'code' => $code,
            'type' => $type,
            'is_used' => false,
            'expires_at' => now()->addMinutes($minutes),
        ]);
    }

    public function isValidFor(string $code, string $type): bool
    {
        return ! $this->is_used
            && $this->type === $type
            && $this->code === $code
            && $this->expires_at->isFuture();
    }
}
