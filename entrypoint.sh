
#!/bin/bash

# Clear and cache configs & routes
php artisan config:clear
php artisan config:cache
php artisan route:cache

# Run database migrations
php artisan migrate --force

# Run portfolio seeders only when explicitly enabled
if [ "${RUN_PORTFOLIO_SEEDERS:-false}" = "true" ]; then
    php artisan db:seed --class=ProjectSeeder --force
    php artisan db:seed --class=SkillSeeder --force
fi

# Start PHP built-in server
exec php -S 0.0.0.0:10000 -t public
