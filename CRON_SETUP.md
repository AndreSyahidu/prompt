# ⏰ Cron Job Setup Guide for PromptForge

## Why Do You Need Cron?

PromptForge uses Laravel's queue system to handle:
- AI optimization requests
- Email notifications
- Analytics processing
- Background tasks

Without cron, these tasks won't run automatically.

---

## Setup in cPanel

### Step 1: Find Your PHP Path

1. Go to cPanel → **Select PHP Version**
2. Look for the PHP binary path (usually `/usr/local/bin/php` or `/usr/bin/php`)
3. Or create a file `phpinfo.php` in public_html:
   ```php
   <?php phpinfo(); ?>
   ```
4. Open it in browser and search for "Server API"

### Step 2: Add Cron Job

1. Go to cPanel → **Cron Jobs**
2. Under **Add New Cron Job**:
   - **Common Settings**: Once Per Minute (*/1)
   - Or set manually:
     - Minute: `*`
     - Hour: `*`
     - Day: `*`
     - Month: `*`
     - Weekday: `*`

3. **Command** (choose one based on your setup):

#### Option A: Standard (Most Common)
```bash
cd /home/username/public_html && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1
```

#### Option B: Alternative PHP Path
```bash
cd /home/username/public_html && /usr/bin/php artisan schedule:run >> /dev/null 2>&1
```

#### Option C: With Logging (for debugging)
```bash
cd /home/username/public_html && /usr/local/bin/php artisan schedule:run >> /home/username/cron.log 2>&1
```

**Replace:**
- `/home/username/public_html` → Your actual path
- `/usr/local/bin/php` → Your actual PHP path

4. Click **Add New Cron Job**

---

## Verify Cron is Working

### Method 1: Check Logs
```bash
tail -f storage/logs/laravel.log
```

You should see entries every minute.

### Method 2: Test Command Manually
```bash
php artisan schedule:run
```

Should output:
```
No scheduled commands are ready to run.
```
Or show commands that ran.

### Method 3: Check Queue
```bash
php artisan queue:work --once
```

Should process any pending jobs.

---

## Troubleshooting

### Cron Not Running?

**Check Path:**
```bash
which php
# or
whereis php
```

**Test Command Manually:**
```bash
cd /home/username/public_html
/usr/local/bin/php artisan schedule:run
```

**Check Permissions:**
```bash
ls -la storage/logs/
# Should be writable (755 or 775)
```

### Jobs Not Processing?

**Check Queue Table:**
```bash
php artisan tinker
>>> DB::table('jobs')->count();
```

If > 0, jobs are queued but not processing.

**Process Manually:**
```bash
php artisan queue:work --once
```

**Check Failed Jobs:**
```bash
php artisan queue:failed
```

---

## Advanced: Multiple Workers

If you have heavy load, add multiple cron jobs:

```bash
# Worker 1 (every minute)
* * * * * cd /path && php artisan queue:work --once --queue=default

# Worker 2 (every minute, delayed by 30 seconds)
* * * * * sleep 30 && cd /path && php artisan queue:work --once --queue=default
```

---

## Sample Cron Jobs for Different Hosting

### Hostinger
```bash
cd /home/u123456789/domains/yourdomain.com/public_html && /usr/bin/php artisan schedule:run >> /dev/null 2>&1
```

### Niagahoster
```bash
cd /home/username/public_html && /usr/local/bin/php8.3 artisan schedule:run >> /dev/null 2>&1
```

### Rumahweb
```bash
cd /home/username/public_html && /opt/alt/php83/usr/bin/php artisan schedule:run >> /dev/null 2>&1
```

### HostGator
```bash
cd /home/username/public_html && /usr/local/bin/ea-php83 artisan schedule:run >> /dev/null 2>&1
```

---

## What Gets Scheduled?

Check your scheduled tasks:
```bash
php artisan schedule:list
```

Default PromptForge schedules:
- **Every minute**: Process queued jobs
- **Hourly**: Clean old analytics data
- **Daily**: Generate daily reports
- **Weekly**: Optimize database tables

---

## Alternative: No Cron Access?

If your hosting doesn't allow cron, use:

### Option 1: External Cron Service
- https://cron-job.org (Free)
- Setup to hit: `https://yourdomain.com/cron/run` every minute

### Option 2: Poor Man's Cron (Not Recommended)
Add to `public/index.php`:
```php
// Run scheduler on every 20th request
if (rand(1, 20) === 1) {
    Artisan::call('schedule:run');
}
```

---

## Need Help?

- Check logs: `storage/logs/laravel.log`
- Test manually: `php artisan schedule:run -v`
- Ask hosting support for PHP path
- Join our Discord: discord.gg/promptforge

---

**Last Updated**: 2024
**Support**: hello@promptforge.com
