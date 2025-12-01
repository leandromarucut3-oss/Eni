# Laravel & Application-Level Security Enhancements for ENI

## 1. ENVIRONMENT VARIABLE SECURITY

### Current Status:
✅ Your `.env` file is NOT in public_html (good!)
✅ Nginx blocks direct `.env` access (good!)

### Verify .env location (should be OUTSIDE public folder):
```
/home/user/
├── Eni-1-main/          # Application root
│   ├── .env            # ✅ PROTECTED - NOT publicly accessible
│   ├── app/
│   ├── config/
│   ├── routes/
│   └── public/         # Web server root
│       ├── index.php
│       └── build/
```

## 2. ADD TO .env FOR ENHANCED SECURITY

```env
# Security settings
APP_ENV=production
APP_DEBUG=false
SESSION_SECURE_COOKIES=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=strict
SANCTUM_STATEFUL_DOMAINS=enienterprise.com,www.enienterprise.com
```

## 3. MIDDLEWARE SECURITY

Add to `app/Http/Middleware/` or update existing:

### Create: app/Http/Middleware/SecurityHeaders.php
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Prevent clickjacking
        $response->header('X-Frame-Options', 'SAMEORIGIN');
        
        // Prevent MIME sniffing
        $response->header('X-Content-Type-Options', 'nosniff');
        
        // Enable XSS protection
        $response->header('X-XSS-Protection', '1; mode=block');
        
        // Enforce HTTPS
        $response->header('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        
        // Referrer policy
        $response->header('Referrer-Policy', 'no-referrer-when-downgrade');

        return $response;
    }
}
```

### Register in app/Http/Kernel.php:
```php
protected $middleware = [
    // ... other middleware
    \App\Http\Middleware\SecurityHeaders::class,
];
```

## 4. RATE LIMITING

### Update config/rate-limiting.php:
```php
'api' => [
    'limit' => '60,per_minute',
],
'login' => [
    'limit' => '5,per_minute',
],
'password_reset' => [
    'limit' => '3,per_hour',
],
'api_deposit' => [
    'limit' => '10,per_minute',
],
```

### Update routes/api.php:
```php
// Rate limit login attempts
Route::middleware('throttle:5,1')->group(function () {
    Route::post('login', [LoginController::class, 'store']);
    Route::post('forgot-password', [PasswordResetController::class, 'send']);
});

// Rate limit sensitive operations
Route::middleware('auth:sanctum', 'throttle:deposit_limit,1')->group(function () {
    Route::post('deposit', [DepositController::class, 'store']);
});
```

## 5. CSRF PROTECTION

✅ Laravel CSRF is enabled by default
✅ Verify in your forms:
```blade
<form method="POST" action="">
    @csrf
    <!-- form fields -->
</form>
```

## 6. SQL INJECTION PREVENTION

✅ Use Laravel query builder (already done):
```php
// ✅ GOOD
$user = User::where('email', $request->email)->first();

// ❌ AVOID
$user = DB::raw("SELECT * FROM users WHERE email = '$email'");
```

## 7. XSS PREVENTION

### In Blade templates, always escape output:
```blade
{{-- ✅ GOOD - Escaped --}}
<p>{{ $user->name }}</p>

{{-- ❌ AVOID - Unescaped --}}
<p>{!! $user->name !!}</p>
```

## 8. PASSWORD SECURITY

### Ensure hash() function is used:
```php
// In User model or when updating passwords
$user->password = Hash::make($request->password);
```

## 9. API AUTHENTICATION

### Use Laravel Sanctum for API:
```php
// In routes/api.php
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);
});
```

## 10. SECURITY CHECKLIST

- [ ] .env file outside public_html
- [ ] APP_DEBUG=false in production
- [ ] APP_KEY set
- [ ] HTTPS/SSL certificate installed
- [ ] Nginx security headers configured
- [ ] Rate limiting enabled
- [ ] Database backups automated
- [ ] Logs monitored regularly
- [ ] Dependencies updated (composer update)
- [ ] Security headers middleware active
- [ ] CORS properly configured
- [ ] Sensitive files not in version control (.gitignore updated)
- [ ] Admin routes protected
- [ ] Two-factor authentication for admin
- [ ] Regular security audits

## 11. MONITORING & ALERTS

### Log suspicious activity:
```bash
# Monitor security logs
tail -f /var/log/nginx/security.log | grep "403\|405"

# Check for brute force attempts
grep "403" /var/log/nginx/security.log | wc -l

# Find scanning attempts
grep -E "\.env|\.git|shell|admin\.php" /var/log/nginx/access.log
```

## 12. ADDITIONAL HARDENING

### Disable file uploads to web-accessible directories:
```php
// In your upload controller
$file->storeAs('uploads', $filename, 'private');
// Use 'private' disk defined in config/filesystems.php
```

### Implement CAPTCHA on sensitive forms:
- Google reCAPTCHA for login, password reset, contact forms
- Protect against automated attacks

### Add Two-Factor Authentication:
- Use Laravel Fortify or Laravel Livewire 2FA packages
- Especially for admin panel

## 13. QUICK SECURITY TEST

Run these commands to verify:
```bash
# Test Nginx configuration
nginx -t

# Check if .env is accessible
curl -I https://enienterprise.com/.env
# Should return 403 Forbidden

# Check security headers
curl -I https://enienterprise.com
# Look for X-Frame-Options, X-Content-Type-Options, etc.

# Test SSL certificate
openssl s_client -connect enienterprise.com:443
```

---

**Next Steps:**
1. Apply Nginx configuration from `nginx-security.conf`
2. Update `.env` with security settings
3. Create/register SecurityHeaders middleware
4. Enable rate limiting in routes
5. Test and monitor
