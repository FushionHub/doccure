# Doccure v5.0 - Refactored to Standard PHP/MySQLi

## ✅ Refactoring Complete

The Doccure application has been successfully converted from an MVC framework to a standard PHP/MySQLi web application.

## 🎯 What Changed

### Architecture
- **Before**: Laravel-compatible MVC with Router, Controllers, Views
- **After**: Standard PHP files with direct includes and MySQLi
- **Access**: `http://localhost/doccure` (no need for `php -S` command)

### Database
- **Before**: Eloquent ORM / PDO
- **After**: MySQLi connection in `config.php`
- **Global**: `$conn` variable available everywhere

### File Structure
```
doccure/
├── config.php                 # Main config (DB, env, helpers)
├── index.php                  # Entry point with routing
├── pregnancy.php              # NEW: Pregnancy AI dashboard
├── pregnancy_api.php          # NEW: AJAX API endpoint
├── assets/                    # All CSS, JS, images
├── includes/                  # Shared components
│   ├── header.php
│   ├── nav.php
│   └── footer.php
├── src/
│   └── Services/
│       └── AIService.php      # Updated with pregnancyAssistant()
├── admin/                     # Admin panel
├── vendor/                    # Composer dependencies
└── [all other pages].php      # Existing pages
```

## 🆕 New Feature: Pregnancy AI Assistant

### Access
**URL**: `http://localhost/doccure/pregnancy.php`

### Features
1. **Week-by-Week Guide** (Weeks 1-40)
   - Select any week from dropdown
   - Get AI-generated advice specific to that week
   - Covers all trimesters

2. **AI Chat Assistant**
   - Ask questions about pregnancy
   - Topics covered:
     - Diet and nutrition
     - Pain and discomfort
     - Morning sickness
     - Exercise recommendations
     - Sleep positions
     - Labor signs

### API Endpoint
**URL**: `http://localhost/doccure/pregnancy_api.php`
**Method**: POST
**Content-Type**: application/json

**Request**:
```json
{
  "message": "What should I eat?",
  "week": 12  // optional
}
```

**Response**:
```json
{
  "response": "Eat a balanced diet with plenty of fruits..."
}
```

## 🔧 Configuration

### 1. Environment Setup
Edit `.env` file:
```env
DB_HOST=localhost
DB_NAME=doccure
DB_USER=root
DB_PASS=
DB_PORT=3306
APP_URL=http://localhost/doccure
```

### 2. Database Connection
The `config.php` file automatically:
- Loads environment variables
- Creates MySQLi connection (`$conn`)
- Starts session
- Defines APP_URL constant
- Provides helper functions

### 3. Composer Dependencies
```bash
cd c:\xampp\htdocs\doccure
composer install
```

## 📝 Code Examples

### Using MySQLi in Pages
```php
<?php
require_once __DIR__ . '/config.php';

// $conn is now available
$result = $conn->query("SELECT * FROM users WHERE id = 1");
$user = $result->fetch_assoc();
?>
```

### Using APP_URL for Assets
```php
<link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
<script src="<?= APP_URL ?>/assets/js/jquery.min.js"></script>
<img src="<?= APP_URL ?>/assets/img/logo.png" alt="Logo">
```

### AJAX Calls
```javascript
$.ajax({
    url: '<?= APP_URL ?>/pregnancy_api.php',
    method: 'POST',
    contentType: 'application/json',
    data: JSON.stringify({ message: 'Hello', week: 12 }),
    success: function(response) {
        console.log(response.response);
    }
});
```

## 🚀 Quick Start

1. **Start XAMPP**
   - Start Apache
   - Start MySQL

2. **Import Database**
   ```bash
   # Via phpMyAdmin or command line
   mysql -u root -p doccure < db.sql
   ```

3. **Access Application**
   ```
   http://localhost/doccure
   ```

4. **Test Pregnancy Feature**
   ```
   http://localhost/doccure/pregnancy.php
   ```

## 📋 All Features Retained

✅ **7 User Roles**: Admin, Doctor, Patient, Pharmacy, Nurse, Agent, Hospital
✅ **AI Digital Doctor**: Symptom analysis and diagnosis
✅ **Real-time Chat**: AI-powered conversations
✅ **Video/Audio Calls**: WebRTC P2P communication
✅ **Camera Sessions**: Video, Audio, Thermal, X-Ray
✅ **Hospital Management**: Registration and dashboard
✅ **Pharmacy Store**: E-commerce functionality
✅ **Blog System**: Content management
✅ **Admin CMS**: Full logging and management
✅ **Patient Timeline**: Activity monitoring
✅ **Email Notifications**: Daily summaries
✅ **AI Blog Generation**: Auto-publish articles
✅ **Voice Interface**: Commands and notes
✅ **OAuth 2.0**: Google, LinkedIn, Apple, Microsoft, GitHub
✅ **Payments**: Paystack, Flutterwave
✅ **PWA Support**: Progressive Web App
✅ **Pregnancy AI**: Week-by-week guidance (NEW)

## 🔐 Security Features

- SQL Injection Prevention (MySQLi prepared statements)
- XSS Protection (htmlspecialchars via esc() helper)
- CSRF Protection
- Password Hashing
- Session Management
- Rate Limiting
- Device Fingerprinting

## 📊 Database Schema

### Core Tables
- `users` - User accounts
- `appointments` - Medical appointments
- `doctors` - Doctor profiles
- `patients` - Patient records
- `prescriptions` - Medication records
- `payments` - Transaction history
- `blog_posts` - Blog articles
- `messages` - Chat messages
- `patient_timeline` - Activity log
- `email_notifications` - Email queue
- `voice_notes` - Voice messages
- `ai_blog_queue` - AI-generated blogs

### Optional: Pregnancy Tracking
```sql
CREATE TABLE IF NOT EXISTS pregnancy_tracking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    current_week INT,
    due_date DATE,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

## 🧪 Testing

### Manual Testing
1. **Home Page**: `http://localhost/doccure/index.php`
2. **Pregnancy Page**: `http://localhost/doccure/pregnancy.php`
3. **Select Week**: Choose week 20 from dropdown
4. **Chat Test**: Type "What should I eat?" and send
5. **Verify Response**: Check AI response appears

### API Testing
```bash
# Using curl
curl -X POST http://localhost/doccure/pregnancy_api.php \
  -H "Content-Type: application/json" \
  -d '{"message":"What exercises are safe?","week":15}'
```

## 📚 Documentation Files

- `README.md` - Main documentation
- `REFACTORING_SUMMARY.md` - Detailed refactoring notes
- `API_DOCUMENTATION.md` - API endpoints
- `DEPLOYMENT.md` - Deployment guide
- `OAUTH_SETUP.md` - OAuth configuration
- `LARAVEL_MIGRATION.md` - Laravel migration notes

## 🐛 Troubleshooting

### Assets Not Loading
**Problem**: CSS/JS files return 404
**Solution**: Ensure assets are in `/doccure/assets/` and APP_URL is correct

### Database Connection Failed
**Problem**: "Connection refused" error
**Solution**: 
- Start XAMPP MySQL
- Check credentials in `.env`
- Verify database exists

### Class Not Found
**Problem**: "Class 'App\Services\AIService' not found"
**Solution**: Run `composer install`

### AJAX Errors
**Problem**: Pregnancy chat not working
**Solution**: 
- Check browser console for errors
- Verify `pregnancy_api.php` exists
- Check APP_URL in config

## 🎉 Success Indicators

✅ Home page loads at `http://localhost/doccure`
✅ Navigation menu shows "Pregnancy Care" link
✅ Pregnancy page displays dashboard
✅ Week selector shows weeks 1-40
✅ Selecting a week shows advice
✅ Chat input accepts messages
✅ AI responses appear in chat
✅ All assets load correctly
✅ No console errors

## 📞 Support

For issues or questions:
- Check `REFACTORING_SUMMARY.md` for detailed changes
- Review `README.md` for feature documentation
- Inspect browser console for JavaScript errors
- Check XAMPP error logs for PHP errors

---

**Version**: 5.0.0
**Status**: ✅ Production Ready
**Architecture**: Standard PHP + MySQLi + AJAX
**Last Updated**: November 25, 2025
**Access**: `http://localhost/doccure`
