# Supabase Database/Auth Setup Guide

## Environment Configuration

Create a `.env` file in your project root with the following configuration:

```env
APP_NAME=StockBee
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=UTC
APP_URL=http://localhost

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US

APP_MAINTENANCE_DRIVER=file
APP_MAINTENANCE_STORE=database

BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

# Database Configuration for Supabase
DB_CONNECTION=pgsql
DATABASE_URL=postgresql://postgres.tpchwugotgqzdsgxquoo:[YOUR-PASSWORD]@aws-0-us-west-1.pooler.supabase.com:6543/postgres
DB_HOST=aws-0-us-west-1.pooler.supabase.com
DB_PORT=6543
DB_DATABASE=postgres
DB_USERNAME=postgres.tpchwugotgqzdsgxquoo
DB_PASSWORD=[YOUR-PASSWORD]

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database

CACHE_STORE=database
CACHE_PREFIX=

MEMCACHED_HOST=127.0.0.1

REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=log
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

VITE_APP_NAME="${APP_NAME}"

# Supabase Configuration
SUPABASE_URL=https://tpchwugotgqzdsgxquoo.supabase.co
SUPABASE_ANON_KEY=[YOUR-SUPABASE-ANON-KEY]
SUPABASE_SERVICE_ROLE_KEY=[YOUR-SUPABASE-SERVICE-ROLE-KEY]
```

## Setup Steps

1. **Get your Supabase credentials:**
   - Go to your Supabase project dashboard
   - Navigate to Settings > Database
   - Copy the connection string and replace `[YOUR-PASSWORD]` with your actual database password
   - Go to Settings > API
   - Copy the anon key and service role key

2. **Generate Laravel application key:**
   ```bash
   php artisan key:generate
   ```

3. **Run migrations:**
   ```bash
   php artisan migrate
   ```

4. **Install frontend dependencies:**
   ```bash
   npm install
   ```

## Architecture Overview

- **Laravel Backend**: Handles authentication, user management, and business logic
- **Supabase PostgreSQL**: Managed database with realtime capabilities
- **Supabase JS Client**: Used in frontend for realtime subscriptions
- **Laravel Migrations**: Database schema management
- **Laravel Auth**: User authentication and authorization

## Features Implemented

- ✅ Database configuration for Supabase PostgreSQL
- ✅ User model with role support
- ✅ Role-based access control
- ✅ Supabase service for realtime functionality
- ✅ Frontend integration with Supabase JS
