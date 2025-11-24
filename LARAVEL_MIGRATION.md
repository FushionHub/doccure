# Laravel Migration Guide for Doccure

## Converting to Full Laravel

While the current implementation uses Laravel's Eloquent ORM and follows MVC patterns, here's how to fully migrate to Laravel:

### 1. Install Laravel
```bash
composer create-project laravel/laravel doccure-laravel
cd doccure-laravel
```

### 2. Copy Database Schema
```bash
# Create migrations from db.sql
php artisan make:migration create_all_tables
```

### 3. Convert Controllers
Move controllers from `src/Controllers/` to `app/Http/Controllers/`

**Example:**
```php
// Before (Custom MVC)
namespace App\Controllers;
use App\Core\Controller;

class HomeController extends Controller {
    public function index() {
        $this->render('home', $data);
    }
}

// After (Laravel)
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class HomeController extends Controller {
    public function index() {
        return view('home', $data);
    }
}
```

### 4. Convert Models
Move models from `src/Models/` to `app/Models/`

**Example:**
```php
// Already using Eloquent, minimal changes needed
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Product extends Model {
    protected $fillable = ['name', 'price', 'stock'];
}
```

### 5. Convert Routes
Move routes from `routes/web.php` to Laravel's `routes/web.php`

**Example:**
```php
// Before
$router->get('/products', [ProductController::class, 'index']);

// After (Laravel)
Route::get('/products', [ProductController::class, 'index']);
```

### 6. Middleware for Rate Limiting
```php
// app/Http/Middleware/RateLimitMiddleware.php
use App\Services\RateLimitService;

public function handle($request, Closure $next, $feature) {
    $rateLimiter = new RateLimitService();
    if (!$rateLimiter->checkLimit(auth()->id(), $feature)) {
        return response()->json(['error' => 'Rate limit exceeded'], 429);
    }
    return $next($request);
}

// Apply in routes
Route::middleware(['auth', 'ratelimit:ai_query'])->group(function() {
    Route::post('/digital-doctor/analyze', [DigitalDoctorController::class, 'analyze']);
});
```

### 7. Scheduled Tasks (Cron Jobs)
```php
// app/Console/Kernel.php
protected function schedule(Schedule $schedule) {
    $schedule->call(function () {
        $cronService = new \App\Services\CronService();
        $cronService->renewSubscriptions();
    })->daily();

    $schedule->call(function () {
        $cronService = new \App\Services\CronService();
        $cronService->cleanupNotifications();
    })->weekly();
}
```

### 8. Queue Jobs for Background Processing
```php
// app/Jobs/SendCallNotification.php
namespace App\Jobs;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;

class SendCallNotification implements ShouldQueue {
    use Queueable, SerializesModels;

    public function handle() {
        // Send push notification
    }
}

// Dispatch
SendCallNotification::dispatch($userId, $callData);
```

### 9. Laravel Sanctum for API Authentication
```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

```php
// routes/api.php
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
```

### 10. Laravel Notifications for Call Alerts
```php
php artisan make:notification IncomingCallNotification

// app/Notifications/IncomingCallNotification.php
public function via($notifiable) {
    return ['database', 'broadcast'];
}

public function toArray($notifiable) {
    return [
        'caller_name' => $this->caller->name,
        'call_type' => $this->callType,
        'session_id' => $this->sessionId
    ];
}

// Send notification
$user->notify(new IncomingCallNotification($caller, $callType, $sessionId));
```

## Key Benefits of Full Laravel

1. **Built-in Features**:
   - Authentication (Breeze, Jetstream)
   - Queue system (Redis, Database)
   - Broadcasting (Pusher, WebSockets)
   - Task scheduling
   - Email sending

2. **Better Testing**:
   - PHPUnit integration
   - Feature tests
   - Browser tests (Dusk)

3. **Ecosystem**:
   - Laravel Nova (Admin panel)
   - Laravel Horizon (Queue monitoring)
   - Laravel Telescope (Debugging)

4. **Performance**:
   - Built-in caching (Redis, Memcached)
   - Query optimization
   - Response caching

## Migration Checklist

- [ ] Install Laravel
- [ ] Migrate database schema
- [ ] Convert all controllers
- [ ] Convert all models
- [ ] Update routes
- [ ] Implement middleware
- [ ] Set up scheduled tasks
- [ ] Configure queue workers
- [ ] Set up broadcasting for real-time features
- [ ] Implement Laravel Sanctum for API
- [ ] Add Laravel Notifications
- [ ] Test all features
- [ ] Deploy

## Estimated Migration Time
- Small team (2-3 developers): 2-3 weeks
- Solo developer: 4-6 weeks

The current implementation is already 70% Laravel-compatible due to Eloquent usage and MVC structure!
