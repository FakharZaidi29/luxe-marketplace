<?php

namespace App\Models;

use App\Notifications\AdminLoginOtpNotification;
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
        'login_otp_code',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'otp_expires_at' => 'datetime',
        'login_otp_expires_at' => 'datetime',
        'permissions' => 'array',
    ];

    /**
     * All permission keys a super_admin can grant to a restricted staff
     * ("admin") account from the Staff & Permissions page, keyed by the
     * value stored in the `permissions` JSON column.
     */
    public const PERMISSIONS = [
        'manage_products' => 'Manage Products',
        'manage_categories' => 'Manage Categories',
        'manage_orders' => 'Manage Orders',
        'manage_coupons' => 'Manage Coupons & Discounts',
        'manage_reviews' => 'Moderate Reviews',
        'manage_messages' => 'View Contact Messages',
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

    /**
     * Whether this user may perform an action gated behind the given
     * permission key. super_admin always passes. A plain "admin" whose
     * `permissions` column is still null is treated as unrestricted
     * (legacy/default behaviour) — restriction only kicks in once a
     * super_admin has explicitly saved a permission set for them.
     */
    public function hasPermission(string $key): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if (!$this->isAdmin()) {
            return false;
        }

        if ($this->permissions === null) {
            return true;
        }

        return in_array($key, $this->permissions, true);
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
        // TEMP: fixed OTP for every account while mail delivery is unreliable.
        // This removes the point of 2FA/verification entirely — revert to
        // random_int(100000, 999999) once real email sending is confirmed
        // working, especially before any real users rely on this.
        $code = '123456';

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

    // ---- Admin login OTP (2FA step-up, separate from email verification) ----

    /**
     * Generate a fresh 6-digit login code, store it (10 minute expiry) and
     * email it. Used as a second factor after an admin/super_admin's
     * password check succeeds, before their session is fully established.
     */
    public function sendAdminLoginOtp(): void
    {
        // TEMP: fixed OTP (see note on sendEmailVerificationNotification above).
        $code = '123456';

        $this->forceFill([
            'login_otp_code' => $code,
            'login_otp_expires_at' => now()->addMinutes(10),
        ])->save();

        try {
            $this->notify(new AdminLoginOtpNotification($code));
        } catch (\Throwable $e) {
            report($e);
            \Illuminate\Support\Facades\Log::info('Admin login OTP for '.$this->email.': '.$code);
        }
    }

    public function isLoginOtpValid(string $code): bool
    {
        return $this->login_otp_code !== null
            && hash_equals((string) $this->login_otp_code, (string) $code)
            && $this->login_otp_expires_at !== null
            && $this->login_otp_expires_at->isFuture();
    }

    public function clearLoginOtp(): void
    {
        $this->forceFill([
            'login_otp_code' => null,
            'login_otp_expires_at' => null,
        ])->save();
    }
}
