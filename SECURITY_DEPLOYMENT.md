# Security Implementation Checklist - ENI Platform

## Summary of Changes

### ✅ What We've Done

1. **Created Security Headers Middleware** (`app/Http/Middleware/SecurityHeaders.php`)
   - Prevents clickjacking attacks
   - Prevents MIME type sniffing
   - Enables browser XSS protection
   - Forces HTTPS with HSTS
   - Manages permissions and CSP

2. **Registered Security Middleware** (`bootstrap/app.php`)
   - Middleware now active on all responses

3. **Enhanced .env Security** (`.env`)
   - Added secure session cookie settings
   - Set strict SAME_SITE policy
   - Added security-related configuration options

4. **Improved .gitignore** (`.gitignore`)
   - Now excludes more sensitive files
   - Better protection against accidental commits

5. **Created Nginx Security Config** (`nginx-security.conf`)
   - Ready for deployment

---

## 🔒 Security Features Implemented

### A. Headers Protection
- ✅ X-Frame-Options: SAMEORIGIN
- ✅ X-Content-Type-Options: nosniff
- ✅ X-XSS-Protection: 1; mode=block
- ✅ Strict-Transport-Security (HSTS)
- ✅ Content-Security-Policy
- ✅ Referrer-Policy
- ✅ Permissions-Policy
- ✅ Cross-Origin policies

### B. Session Security
- ✅ SESSION_SECURE_COOKIES=true (HTTPS only)
- ✅ SESSION_HTTP_ONLY=true (JavaScript cannot access)
- ✅ SESSION_SAME_SITE=strict (Cross-site request protection)

### C. File Protection
- ✅ .env file protected from web access
- ✅ .git directory blocked
- ✅ Backup files blocked
- ✅ Configuration files blocked

---

## 🚀 Deployment Instructions

### Step 1: Apply Changes to Live Server

```bash
# SSH into your server
ssh user@enienterprise.com

# Navigate to project
cd /home/user/Eni-1-main

# Pull latest changes (or manually deploy files)
git pull origin main

# The middleware changes are automatically active!
```

### Step 2: Configure Nginx (CRITICAL)

```bash
# Edit your Nginx configuration
sudo nano /etc/nginx/sites-available/enienterprise.com

# OR if using a different path:
sudo nano /etc/nginx/conf.d/enienterprise.conf
```

**Add these sections to your server block:**

```nginx
# At the TOP of your server block, add rate limit zones (in http block FIRST):
http {
    limit_req_zone $binary_remote_addr zone=api_limit:10m rate=10r/s;
    limit_req_zone $binary_remote_addr zone=login_limit:10m rate=5r/m;
    limit_req_zone $binary_remote_addr zone=general_limit:10m rate=100r/m;
    
    # ... rest of http block ...
}

# In your server block:
server {
    server_name enienterprise.com www.enienterprise.com;
    
    # Hide Nginx version
    server_tokens off;

    # ===== SECURITY: BLOCK SENSITIVE FILES =====
    location ~ /\.env {
        deny all;
        access_log off;
        log_not_found off;
    }

    location ~ /api/\.env {
        deny all;
        access_log off;
        log_not_found off;
    }

    location ~ /\.git {
        deny all;
        access_log off;
        log_not_found off;
    }

    location ~ /\. {
        deny all;
        access_log off;
        log_not_found off;
    }

    location ~ \.(bak|backup|old|orig|sql|swp|tmp)$ {
        deny all;
        access_log off;
        log_not_found off;
    }

    location ~ composer\.(json|lock) {
        deny all;
        access_log off;
        log_not_found off;
    }

    # ===== RATE LIMITING =====
    location ~ ^/(login|authenticate|forgot-password) {
        limit_req zone=login_limit burst=5 nodelay;
        limit_req_status 429;
        
        # Pass to PHP/Laravel
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ ^/api/ {
        limit_req zone=api_limit burst=20 nodelay;
        limit_req_status 429;
        
        # Pass to PHP/Laravel
        try_files $uri $uri/ /index.php?$query_string;
    }

    # ===== BLOCK ATTACK PATTERNS =====
    if ($query_string ~* "union.*select|select.*from|insert.*into") {
        return 403;
    }

    if ($request_uri ~* "\.\./|\.\.|%2e%2e") {
        return 403;
    }

    # ===== SECURITY HEADERS =====
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    
    # ... rest of your server block ...
}
```

### Step 3: Test Nginx Configuration

```bash
# Test syntax
sudo nginx -t

# If OK, reload Nginx
sudo systemctl reload nginx

# Verify it's running
sudo systemctl status nginx
```

### Step 4: Verify Security Headers

```bash
# Check if security headers are present
curl -I https://enienterprise.com

# Should return:
# X-Frame-Options: SAMEORIGIN
# X-Content-Type-Options: nosniff
# X-XSS-Protection: 1; mode=block
# Strict-Transport-Security: max-age=31536000
```

### Step 5: Test Protected Files

```bash
# These should all return 403 Forbidden:
curl -I https://enienterprise.com/.env
curl -I https://enienterprise.com/api/.env
curl -I https://enienterprise.com/.git
curl -I https://enienterprise.com/config.bak

# Test with malicious query strings (should return 403):
curl "https://enienterprise.com/?id=1%20union%20select"
```

### Step 6: Monitor Logs

```bash
# Watch for security events in real-time
tail -f /var/log/nginx/error.log

# Monitor denied requests
grep "403" /var/log/nginx/access.log | tail -20

# Count scanning attempts
grep -c "\.env\|\.git\|admin\.php" /var/log/nginx/access.log
```

---

## 📋 Production Security Checklist

Before going live, verify:

- [ ] **HTTPS/SSL Certificate** - Installed and valid
- [ ] **APP_DEBUG=false** - Set in .env
- [ ] **Nginx rate limiting** - Configured and tested
- [ ] **Security headers** - Verified with curl
- [ ] **Sensitive files blocked** - .env, .git, etc. return 403
- [ ] **File permissions** - `/storage` and `/bootstrap/cache` are writable
- [ ] **Database backups** - Automated and encrypted
- [ ] **Error logs** - Being monitored
- [ ] **CORS** - Properly configured for your domain
- [ ] **Database** - Using strong passwords
- [ ] **Admin panel** - Behind firewall or IP whitelist
- [ ] **Dependencies** - Updated (composer update)
- [ ] **Session timeout** - Reasonable (currently 120 minutes)

---

## 🔍 Common Security Tests

### Test 1: Block .env File
```bash
curl -I https://enienterprise.com/.env
# Expected: HTTP/1.1 403 Forbidden
```

### Test 2: Security Headers Present
```bash
curl -I https://enienterprise.com | grep -E "X-Frame|X-Content|X-XSS|Strict"
# Should show all security headers
```

### Test 3: Block SQL Injection
```bash
curl "https://enienterprise.com/?id=1' OR '1'='1"
# Should be blocked
```

### Test 4: HTTPS Redirect
```bash
curl -I http://enienterprise.com
# Should redirect to https://
```

### Test 5: Login Rate Limiting
```bash
# Make 10 login attempts rapidly
for i in {1..10}; do
  curl -X POST https://enienterprise.com/login \
    -d "email=test@test.com&password=test" \
  sleep 0.1
done
# After 5 attempts, should get 429 (Too Many Requests)
```

---

## 📊 Monitoring & Alerts

### Set Up Log Monitoring

```bash
# Check suspicious patterns daily
grep -E "403|405|429" /var/log/nginx/access.log | wc -l

# Watch for scanning attempts
grep -i "\.env\|\.git\|shell\|admin\.php" /var/log/nginx/access.log

# Monitor PHP errors
tail -f /var/log/php-fpm.log
```

### Set Up Alerts (Optional)

Create a cron job to alert on suspicious activity:

```bash
# /usr/local/bin/security-check.sh
#!/bin/bash

THRESHOLD=100
COUNT=$(grep "403" /var/log/nginx/access.log | wc -l)

if [ $COUNT -gt $THRESHOLD ]; then
    echo "High number of blocked requests: $COUNT" | \
    mail -s "Security Alert: Nginx 403s" admin@enienterprise.com
fi

# Add to crontab
# 0 * * * * /usr/local/bin/security-check.sh
```

---

## 🆘 Troubleshooting

### Problem: Security headers not appearing
```bash
# Check if middleware is registered
grep -r "SecurityHeaders" bootstrap/app.php

# Restart PHP-FPM
sudo systemctl restart php8.2-fpm
```

### Problem: Legitimate requests blocked
```bash
# Check IP addresses making requests
grep "403" /var/log/nginx/access.log | awk '{print $1}' | sort | uniq -c

# Whitelist IPs if needed in Nginx:
location /admin {
    allow 203.0.113.0/24;  # Your office IP
    deny all;
    # ... rest of config
}
```

### Problem: Rate limiting too strict
```bash
# Adjust limits in nginx.conf
limit_req_zone $binary_remote_addr zone=login_limit:10m rate=10r/m;
# Changed from 5r/m to 10r/m
```

---

## 📞 Support

If you need help:

1. Check `/var/log/nginx/error.log` for errors
2. Check `/var/log/nginx/access.log` for blocked requests
3. Run `nginx -t` to verify configuration syntax
4. Review the `SECURITY.md` file for additional details

---

**Last Updated:** December 1, 2025
**Version:** 1.0
**Status:** Production Ready ✅
