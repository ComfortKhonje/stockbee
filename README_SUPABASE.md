# Supabase Database/Auth Strategy Implementation

This Laravel application implements a hybrid database/auth strategy using Supabase PostgreSQL as the database backend while maintaining Laravel's authentication system.

## Architecture Overview

```
┌─────────────────┐    ┌──────────────────┐    ┌─────────────────┐
│   Frontend      │    │   Laravel API    │    │   Supabase      │
│   (JavaScript)  │◄──►│   (Backend)      │◄──►│   PostgreSQL    │
│                 │    │                  │    │                 │
│ • Supabase JS   │    │ • Auth System    │    │ • Managed DB    │
│ • Realtime      │    │ • User/Role Mgmt │    │ • Realtime      │
│ • Subscriptions │    │ • Business Logic │    │ • Row Level     │
└─────────────────┘    └──────────────────┘    └─────────────────┘
```

## Key Features

- ✅ **Laravel Authentication**: Full user management with Laravel's built-in auth system
- ✅ **Supabase PostgreSQL**: Managed database with realtime capabilities
- ✅ **Role-Based Access Control**: Flexible user roles and permissions
- ✅ **Realtime Updates**: Live data synchronization using Supabase JS
- ✅ **API-First Design**: RESTful API endpoints for all operations
- ✅ **Frontend Integration**: Ready-to-use JavaScript components

## Database Schema

### Users Table
```sql
users:
- id (bigint, primary key)
- name (varchar)
- email (varchar, unique)
- password (varchar, hashed)
- avatar_url (varchar, nullable)
- phone (varchar, nullable)
- is_active (boolean, default true)
- last_login_at (timestamp, nullable)
- email_verified_at (timestamp, nullable)
- remember_token (varchar, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

### Roles Table
```sql
roles:
- id (bigint, primary key)
- name (varchar, unique)
- display_name (varchar)
- description (text, nullable)
- is_active (boolean, default true)
- created_at (timestamp)
- updated_at (timestamp)
```

### User Roles Pivot Table
```sql
user_roles:
- id (bigint, primary key)
- user_id (bigint, foreign key)
- role_id (bigint, foreign key)
- created_at (timestamp)
- updated_at (timestamp)
- unique(user_id, role_id)
```

## Setup Instructions

### 1. Environment Configuration

Create a `.env` file with the following configuration:

```env
# Database Configuration
DB_CONNECTION=pgsql
DATABASE_URL=postgresql://postgres.tpchwugotgqzdsgxquoo:[YOUR-PASSWORD]@aws-0-us-west-1.pooler.supabase.com:6543/postgres
DB_HOST=aws-0-us-west-1.pooler.supabase.com
DB_PORT=6543
DB_DATABASE=postgres
DB_USERNAME=postgres.tpchwugotgqzdsgxquoo
DB_PASSWORD=[YOUR-PASSWORD]

# Supabase Configuration
SUPABASE_URL=https://tpchwugotgqzdsgxquoo.supabase.co
SUPABASE_ANON_KEY=[YOUR-SUPABASE-ANON-KEY]
SUPABASE_SERVICE_ROLE_KEY=[YOUR-SUPABASE-SERVICE-ROLE-KEY]

# Frontend Environment Variables (for Vite)
VITE_SUPABASE_URL=https://tpchwugotgqzdsgxquoo.supabase.co
VITE_SUPABASE_ANON_KEY=[YOUR-SUPABASE-ANON-KEY]
```

### 2. Install Dependencies

```bash
# PHP dependencies
composer install

# JavaScript dependencies
npm install
```

### 3. Generate Application Key

```bash
php artisan key:generate
```

### 4. Run Migrations

```bash
php artisan migrate
```

### 5. Seed Roles

```bash
php artisan db:seed --class=RoleSeeder
```

### 6. Build Frontend Assets

```bash
npm run build
# or for development
npm run dev
```

## API Endpoints

### User Management

| Method | Endpoint | Description | Middleware |
|--------|----------|-------------|------------|
| GET | `/api/users` | List all users | auth:sanctum |
| POST | `/api/users` | Create new user | auth:sanctum |
| GET | `/api/users/{id}` | Get user details | auth:sanctum |
| PUT | `/api/users/{id}` | Update user | auth:sanctum |
| DELETE | `/api/users/{id}` | Delete user | auth:sanctum |
| POST | `/api/users/{id}/assign-role` | Assign role to user | auth:sanctum |
| DELETE | `/api/users/{id}/remove-role` | Remove role from user | auth:sanctum |

### Role Management

| Method | Endpoint | Description | Middleware |
|--------|----------|-------------|------------|
| GET | `/api/roles` | List all roles | auth:sanctum, role:admin |
| POST | `/api/roles` | Create new role | auth:sanctum, role:admin |
| GET | `/api/roles/{id}` | Get role details | auth:sanctum, role:admin |
| PUT | `/api/roles/{id}` | Update role | auth:sanctum, role:admin |
| DELETE | `/api/roles/{id}` | Delete role | auth:sanctum, role:admin |
| GET | `/api/roles/active` | Get active roles | - |

## Frontend Usage

### Basic Supabase Integration

```javascript
import { supabase, realtimeManager, supabaseUtils } from './supabase.js'

// Subscribe to user changes
realtimeManager.subscribeToTable('users', (payload) => {
    console.log('User changed:', payload)
})

// Subscribe to specific user
realtimeManager.subscribeToUser(1, (payload) => {
    console.log('User 1 changed:', payload)
})
```

### Realtime Users Component

```html
<div id="realtime-users"></div>

<script>
// Initialize the component
const realtimeUsers = new RealtimeUsers('realtime-users')
</script>
```

## Backend Usage

### User Model

```php
use App\Models\User;

// Check user roles
$user = User::find(1);
$user->hasRole('admin'); // true/false
$user->hasAnyRole(['admin', 'moderator']); // true/false

// Assign/remove roles
$user->assignRole('admin');
$user->removeRole('moderator');

// Get role names
$roles = $user->getRoleNames(); // ['admin', 'user']
```

### Role Model

```php
use App\Models\Role;

// Find role by name
$role = Role::findByName('admin');

// Get active roles
$activeRoles = Role::active()->get();

// Check role users
$role = Role::find(1);
$users = $role->users; // Collection of users
```

### Supabase Service

```php
use App\Services\SupabaseService;

$supabase = new SupabaseService();

// Subscribe to table changes
$supabase->subscribeToTable('users', function($payload) {
    // Handle user changes
});

// Broadcast message
$supabase->broadcast('notifications', 'user_updated', [
    'user_id' => 1,
    'message' => 'User profile updated'
]);
```

## Middleware Usage

### Role-Based Access Control

```php
// In routes/web.php or routes/api.php
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Admin-only routes
});

Route::middleware(['auth', 'role:admin,moderator'])->group(function () {
    // Admin or moderator routes
});
```

## Realtime Features

### Supported Events

- **INSERT**: New records added
- **UPDATE**: Records modified
- **DELETE**: Records removed

### Subscription Types

1. **Table Subscriptions**: Listen to all changes in a table
2. **Record Subscriptions**: Listen to changes in a specific record
3. **User Subscriptions**: Listen to changes for a specific user
4. **Custom Subscriptions**: Subscribe to any table with custom filters

### Connection Management

```javascript
// Check connection status
const status = realtimeManager.getConnectionStatus()

// Disconnect all subscriptions
realtimeManager.unsubscribeAll()

// Disconnect specific subscription
realtimeManager.unsubscribe('users_changes')
```

## Security Considerations

1. **Database Security**: Supabase provides row-level security (RLS)
2. **API Security**: Laravel's built-in CSRF protection and validation
3. **Authentication**: Laravel handles user authentication
4. **Authorization**: Role-based access control via middleware
5. **Realtime Security**: Supabase handles realtime authentication

## Development Workflow

1. **Database Changes**: Use Laravel migrations
2. **API Development**: Create controllers and routes
3. **Frontend Integration**: Use Supabase JS for realtime features
4. **Testing**: Test both API endpoints and realtime functionality

## Troubleshooting

### Common Issues

1. **Connection Issues**: Check Supabase URL and keys
2. **Migration Errors**: Ensure database credentials are correct
3. **Realtime Not Working**: Verify Supabase project settings
4. **CORS Issues**: Configure Supabase CORS settings

### Debug Mode

Enable debug mode in your `.env`:

```env
APP_DEBUG=true
LOG_LEVEL=debug
```

## Demo Page

Visit `/realtime-demo` to see the implementation in action. This page demonstrates:

- Real-time user updates
- Connection status monitoring
- API testing functionality
- Live data synchronization

## Next Steps

1. Configure your Supabase project settings
2. Set up proper authentication flows
3. Implement additional realtime features
4. Add more sophisticated role permissions
5. Deploy to production with proper security measures

## Support

For issues related to:
- **Laravel**: Check Laravel documentation
- **Supabase**: Check Supabase documentation
- **This Implementation**: Review the code and configuration
