# 📋 Deployment Checklist - PromptForge

## Pre-Deployment (Local Development)

### 1. Build Assets
```bash
npm install
npm run build
```

This creates optimized assets in `public/build/`

### 2. Test Installation Locally
```bash
php artisan migrate:fresh --seed
php artisan serve
```

Visit `http://localhost:8000/install.php`

### 3. Run Tests (if available)
```bash
php artisan test
```

### 4. Optimize Autoloader
```bash
composer install --no-dev --optimize-autoloader
composer dump-autoload --optimize
```

### 5. Create Deployment Package
```bash
# Remove development files
rm -rf node_modules
rm -rf tests
rm .env

# Create ZIP
zip -r promptforge-deploy.zip . -x "*.git*" -x "*node_modules*" -x "*tests*"
```

---

## Deployment to cPanel

### Step 1: Pre-Flight Checks ✈️

- [ ] PHP 8.3+ available on server
- [ ] MySQL 8.0+ or MariaDB 10.5+
- [ ] All required PHP extensions installed
- [ ] cPanel access available
- [ ] Domain/subdomain configured
- [ ] SSL certificate installed (Let's Encrypt)

### Step 2: Upload Files 📤

- [ ] Upload ZIP to cPanel File Manager
- [ ] Extract to correct directory (`public_html` or subdomain folder)
- [ ] Verify all files uploaded (check `artisan`, `composer.json`, etc.)

### Step 3: Set Permissions 🔒

```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

- [ ] `storage/` → 755
- [ ] `storage/framework/` → 755
- [ ] `storage/logs/` → 755
- [ ] `bootstrap/cache/` → 755

### Step 4: Database Setup 🗄️

- [ ] Create MySQL database in cPanel
- [ ] Create MySQL user
- [ ] Add user to database with ALL PRIVILEGES
- [ ] Note down: DB_HOST, DB_NAME, DB_USER, DB_PASS

### Step 5: Run Web Installer 🚀

- [ ] Visit `https://yourdomain.com`
- [ ] Complete Step 1: Requirements Check
- [ ] Complete Step 2: Database Configuration
- [ ] Complete Step 3: Admin Account Creation
- [ ] Complete Step 4: Auto-Installation
- [ ] Verify "Installation Successful" message

### Step 6: Security Hardening 🛡️

- [ ] Delete `public/install.php`
- [ ] Verify `.env` has `APP_INSTALLED=true`
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Set `APP_ENV=production` in `.env`
- [ ] Verify `APP_KEY` is set (random string)
- [ ] Check `.htaccess` exists in `public/`

### Step 7: Cron Job Setup ⏰

- [ ] Find PHP binary path
- [ ] Add cron job in cPanel
- [ ] Test: `php artisan schedule:run`
- [ ] Verify cron runs every minute

Cron command:
```bash
* * * * * cd /home/username/public_html && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1
```

### Step 8: API Keys Configuration 🔑

Edit `.env` and add:

- [ ] `OPENAI_API_KEY` (if using GPT-4)
- [ ] `ANTHROPIC_API_KEY` (if using Claude)
- [ ] `GROQ_API_KEY` (free, recommended!)
- [ ] `GOOGLE_AI_API_KEY` (free, recommended!)

### Step 9: Email Configuration 📧

Configure mail settings in `.env`:

**Option A: SMTP (Recommended)**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="PromptForge"
```

**Option B: cPanel Email**
```env
MAIL_MAILER=smtp
MAIL_HOST=mail.yourdomain.com
MAIL_PORT=587
MAIL_USERNAME=noreply@yourdomain.com
MAIL_PASSWORD=your-cpanel-email-password
MAIL_ENCRYPTION=tls
```

- [ ] Test email: `php artisan tinker` → `Mail::raw('Test', function($m) { $m->to('you@email.com')->subject('Test'); });`

### Step 10: Optimization 🚄

Run these commands via SSH or cPanel Terminal:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link
```

- [ ] Config cached
- [ ] Routes cached
- [ ] Views cached
- [ ] Storage linked

### Step 11: Testing ✅

- [ ] Can access homepage: `https://yourdomain.com`
- [ ] Can login: `https://yourdomain.com/login`
- [ ] Can access dashboard
- [ ] Can create new prompt
- [ ] Can test prompt in playground
- [ ] Admin panel works: `https://yourdomain.com/admin`
- [ ] File uploads work
- [ ] AI optimization works (with API key)

### Step 12: Monitoring 📊

- [ ] Check logs: `storage/logs/laravel.log`
- [ ] Monitor disk usage in cPanel
- [ ] Setup uptime monitoring (UptimeRobot, Pingdom)
- [ ] Enable Google Analytics (optional)

### Step 13: Backup Strategy 💾

- [ ] Setup automatic database backups in cPanel
- [ ] Backup `.env` file securely
- [ ] Document all API keys separately
- [ ] Test restore procedure

---

## Post-Deployment

### Immediate Actions

1. **Change Default Admin Password**
   - Login as admin
   - Go to Profile → Change Password
   - Use strong password (16+ chars)

2. **Verify Security**
   ```bash
   # Check if installer is deleted
   ls public/install.php  # Should not exist

   # Check .env permissions
   ls -la .env  # Should be 644 or 600
   ```

3. **Setup 2FA** (if plugin installed)
   - Enable for admin account
   - Store backup codes safely

### Performance Tuning

1. **Enable OPcache** (cPanel → PHP Options)
   ```
   opcache.enable = 1
   opcache.memory_consumption = 128
   opcache.max_accelerated_files = 10000
   ```

2. **Database Indexing**
   ```sql
   ALTER TABLE prompts ADD FULLTEXT INDEX ft_search (title, content);
   ALTER TABLE prompt_analytics ADD INDEX idx_created (created_at);
   ```

3. **Enable Gzip Compression**
   Check `.htaccess` has:
   ```apache
   <IfModule mod_deflate.c>
       AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css application/javascript
   </IfModule>
   ```

### Monitoring & Maintenance

1. **Weekly Tasks**
   - Check error logs
   - Review disk space usage
   - Monitor API costs

2. **Monthly Tasks**
   - Update dependencies: `composer update`
   - Optimize database: `php artisan db:optimize`
   - Review user feedback

3. **Quarterly Tasks**
   - Security audit
   - Performance review
   - Feature planning

---

## Rollback Plan

If something goes wrong:

1. **Backup Current State**
   ```bash
   # Database
   mysqldump -u user -p database > backup.sql

   # Files
   tar -czf backup.tar.gz .
   ```

2. **Restore Previous Version**
   - Upload old files
   - Restore old database
   - Clear caches

3. **Emergency Contact**
   - Hosting support: [provider phone/email]
   - Developer: [your email]
   - Backup admin: [backup person]

---

## Troubleshooting Common Issues

### 500 Error
```bash
# Check logs
tail -f storage/logs/laravel.log

# Clear caches
php artisan cache:clear
php artisan config:clear
```

### White Screen
```bash
# Enable debug temporarily
nano .env
# Set APP_DEBUG=true
# Check error, then set back to false
```

### Permissions Error
```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chown -R username:username storage
```

### Database Connection Failed
```bash
# Test connection
php artisan tinker
>>> DB::connection()->getPdo();

# Check .env credentials
nano .env
```

---

## Support Contacts

- **Documentation**: README-ID.md
- **Cron Setup**: CRON_SETUP.md
- **Community**: Discord, Forum
- **Emergency**: hello@promptforge.com

---

## Deployment Complete! 🎉

Your PromptForge instance is now live and ready to use!

**Final Checklist:**
- ✅ Application accessible
- ✅ SSL working (https)
- ✅ Admin can login
- ✅ Cron job running
- ✅ API keys configured
- ✅ Email working
- ✅ Backups setup
- ✅ Monitoring active

**Share your instance with the community!**

Tweet: "Just deployed @promptforge on shared hosting! 🚀 #Laravel #SaaS #AI"

---

**Deployed By**: _________________
**Date**: _________________
**Version**: 1.0.0
**Domain**: _________________
