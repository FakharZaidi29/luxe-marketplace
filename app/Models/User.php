<?php

namespace App\Models;

use App\Notifications\OtpVerificationNotification;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable, MustVerifyEmailTrait;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'shop_name',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'otp_code',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'otp_expires_at' => 'datetime',
    ];

    // ---- Role helpers ----
    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'super_admin']);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isSeller(): bool
    {
        return $this->role === 'seller';
    }

    public function isBuyer(): bool
    {
        return $this->role === 'buyer';
    }

    // ---- Relationships ----
    public function products()
    {
        return $this->hasMany(Product::class, 'seller_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function wishlist()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // ---- OTP email verification ----

    /**
     * Generate a fresh 6-digit OTP, store it (10 minute expiry) and email it.
     * Overrides the default Breeze/Laravel "click a signed link" verification
     * notification with a one-time code sent to the user's inbox instead.
     */
    public function sendEmailVerificationNotification(): void
    {
        $code = (string) random_int(100000, 999999);

        $this->forceFill([
            'otp_code' => $code,
            'otp_expires_at' => now()->addMinutes(10),
        ])->save();

        try {
            $this->notify(new OtpVerificationNotification($code));
        } catch (\Throwable $e) {
            // Don't let a mail/SMTP misconfiguration break registration or login —
            // the code is already saved, so the user can still use "Resend Code"
            // once mail is working, and admins can see it logged below.
            report($e);
            \Illuminate\Support\Facades\Log::info('OTP for '.$this->email.': '.$code);
        }
    }

    public function isOtpValid(string $code): bool
    {
        return $this->otp_code !== null
            && hash_equals((string) $this->otp_code, (string) $code)
            && $this->otp_expires_at !== null
            && $this->otp_expires_at->isFuture();
    }

    public function markOtpVerified(): void
    {
        $this->forceFill([
            'email_verified_at' => now(),
            'otp_code' => null,
            'otp_expires_at' => null,
        ])->save();
    }
}
