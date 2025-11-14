#!/bin/bash

###############################################################################
# PromptForge - Post-Installation Cleanup Script
# This script removes installer files and optimizes the installation
###############################################################################

echo "🚀 PromptForge - Post-Installation Cleanup"
echo "=========================================="
echo ""

# Check if we're in the right directory
if [ ! -f "artisan" ]; then
    echo "❌ Error: Please run this script from the Laravel root directory"
    exit 1
fi

# Remove installer files
echo "🗑️  Removing installer files..."
if [ -f "public/install.php" ]; then
    rm public/install.php
    echo "✅ Removed public/install.php"
else
    echo "⚠️  public/install.php not found (already removed?)"
fi

# Set proper permissions
echo ""
echo "🔒 Setting proper permissions..."
chmod -R 755 storage
chmod -R 755 bootstrap/cache
echo "✅ Permissions updated"

# Clear all caches
echo ""
echo "🧹 Clearing caches..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
echo "✅ Caches cleared"

# Optimize for production
echo ""
echo "⚡ Optimizing for production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
echo "✅ Optimization complete"

# Create storage link if not exists
echo ""
echo "🔗 Creating storage symbolic link..."
php artisan storage:link
echo "✅ Storage link created"

# Update .env to mark as installed
echo ""
echo "📝 Marking installation as complete..."
if grep -q "APP_INSTALLED=false" .env; then
    sed -i 's/APP_INSTALLED=false/APP_INSTALLED=true/g' .env
    echo "✅ Installation marked as complete"
else
    echo "⚠️  APP_INSTALLED already set to true"
fi

echo ""
echo "✅ Cleanup Complete!"
echo ""
echo "📋 Next Steps:"
echo "1. Visit your site: $(grep APP_URL .env | cut -d '=' -f2)"
echo "2. Login with your admin credentials"
echo "3. Setup cron job for queue processing"
echo "4. Add API keys in .env for AI features"
echo ""
echo "📚 Documentation: README-ID.md"
echo ""
echo "🎉 Happy Prompting!"
