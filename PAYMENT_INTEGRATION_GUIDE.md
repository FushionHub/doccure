# Doccure - Async Checkout & Payment Integration Update

## Summary of Changes

### 1. **Async Checkout Page** (`checkout.php`)
- **Implemented**: Fully async checkout with Paystack and Flutterwave payment gateways
- **Features**:
  - Real-time date & time selection (min: today, max: 30 days ahead)
  - Client-side payment SDK integration (no page reloads)
  - Live booking summary that updates as user selects date/time
  - Automatic server-side payment verification
  - Creates appointment and invoice on successful payment
  - Validates personal info (name, email, phone) before payment
  - Doctor tracking via `doctor_id` parameter

### 2. **Invoice Management**

#### `invoices.php` - Payment Invoice Listing
- Dynamic list of all payment invoices from database
- Shows patient name, doctor, amount, status, and date
- Filter buttons for All / Paid / Unpaid invoices
- View and Print actions for each invoice
- Status badges (Success/Warning/Info colors)

#### `invoice-view.php` - Detailed Invoice View
- Comprehensive invoice detail page
- Shows:
  - Invoice number and date
  - Patient billing information
  - Doctor consultation details
  - Appointment scheduled time
  - Amount breakdown (subtotal, tax, total)
  - Payment method and paid date
- Print-friendly view (optimized for printing)
- Back navigation to invoices list

### 3. **Database Invoice Creation** (`payments_verify.php`)
- Updated to create invoice record after successful payment verification
- Invoice status set to 'paid' on successful verification
- Stores invoice with appointment reference
- Confirmation email includes invoice number

### 4. **Query Helpers** (`includes/queries.php`)
- **Added functions**:
  - `createInvoice()` - Create invoice for appointment with amount and status
  - `getInvoices()` - Retrieve invoices with optional patient/doctor filtering
  - `getInvoiceById()` - Fetch single invoice with full details

### 5. **Booking Page** (`booking.php`)
- Already configured with:
  - Real-time date/time slot selection
  - Doctor tracking via `doctor_id` parameter
  - Dynamic proceed link with doctor_id and scheduled datetime

### 6. **Home Page** (`index.php`)
- "Book Now" buttons already link to booking.php with doctor_id parameter
- Enables fast per-doctor booking tracking

## Payment Flow (Complete End-to-End)

```
1. User selects doctor from index.php
   ↓
2. Booking page (booking.php) - select date/time
   ↓
3. User clicks "Proceed to Pay" → checkout.php
   ↓
4. Checkout page:
   - Enter personal info (name, email, phone)
   - Select appointment date & time
   - Choose payment gateway (Paystack or Flutterwave)
   ↓
5. Client-side SDK handling (no page reload)
   - Paystack Inline popup or
   - Flutterwave HPP (hosted checkout)
   ↓
6. Payment verification (payments_verify.php)
   - Verify with provider API
   - Create appointment (status: confirmed)
   - Create invoice (status: paid)
   - Send confirmation email
   ↓
7. Success page (booking-success.php)
   - Redirect with appointment_id & invoice_id
   ↓
8. Invoices accessible via invoices.php
   - View detailed invoice-view.php
   - Print invoice
```

## Configuration Required

### Payment Provider Keys (`config/payments.php`)
```php
'paystack' => [
    'public_key' => 'pk_test_YOUR_TEST_KEY',      // Replace with your test key
    'secret_key' => 'sk_test_YOUR_TEST_KEY',      // Replace with your secret key
],
'flutterwave' => [
    'public_key' => 'FLWPUBK_TEST_YOUR_KEY',      // Replace with your test key
    'secret_key' => 'FLWSECK_TEST_YOUR_KEY',      // Replace with your secret key
],
'currency' => 'NGN',                              // USD, GHS, KES, etc.
```

## Testing

### Test Paystack Integration
1. Go to `index.php` → Select a doctor → Click "Book Now"
2. Select appointment date & time
3. Click "Proceed to Pay" → Checkout
4. Enter test details (name, email, phone)
5. Select date/time for appointment
6. Click "Pay with Paystack"
7. Use test card: `4111111111111111` (any future date, any CVV)

### Test Flutterwave Integration
1. Follow same steps as Paystack
2. Click "Pay with Flutterwave"
3. Use test card info (varies by provider)

### Verify Invoice Creation
1. After successful payment, check `invoices.php`
2. Should see the new invoice in the list
3. Click "View" to see detailed invoice
4. Click "Print" to print-friendly version

## Database Schema (Pre-existing)

```sql
-- Appointments table (status: pending/confirmed/cancelled/completed)
CREATE TABLE appointments (
  id BIGINT UNSIGNED PRIMARY KEY,
  patient_id INT UNSIGNED,
  doctor_id INT UNSIGNED,
  scheduled_at DATETIME,
  duration_minutes SMALLINT,
  status ENUM(...),
  fee DECIMAL(10,2),
  ...
);

-- Invoices table (linked to appointments)
CREATE TABLE invoices (
  id BIGINT UNSIGNED PRIMARY KEY,
  appointment_id BIGINT UNSIGNED,
  amount DECIMAL(10,2),
  status ENUM('draft','unpaid','paid','refunded'),
  issued_at DATETIME,
  paid_at DATETIME,
  ...
);
```

## Security Notes

### Implemented
- Input validation on checkout form
- htmlspecialchars() escaping on output
- PDO prepared statements for DB queries

### Recommended for Production
- Add CSRF token protection to all forms
- Implement session authentication
- Validate appointment times against doctor availability
- Add rate limiting on payment verification endpoint
- Use HTTPS only
- Implement proper logging for sensitive operations
- Add automated email retry mechanism
- Validate payment amounts against doctor fees

## Email Configuration

Currently uses PHP `mail()` function. For reliable delivery in production:
1. Install PHPMailer: `composer require phpmailer/phpmailer`
2. Configure SMTP in `includes/mailer.php`
3. Use dedicated email service (SendGrid, AWS SES, etc.)

## File Changes Summary

| File | Status | Changes |
|------|--------|---------|
| `checkout.php` | Created | Async payment checkout with date/time selection |
| `invoices.php` | Updated | Dynamic invoice listing from DB |
| `invoice-view.php` | Updated | Detailed invoice view and print |
| `payments_verify.php` | Updated | Invoice creation on payment success |
| `includes/queries.php` | Updated | Added invoice helper functions |
| `config/payments.php` | Existing | Update with real API keys |

## Next Steps

1. **Add real payment provider keys** to `config/payments.php`
2. **Test payment flows** with both Paystack and Flutterwave sandbox
3. **Monitor logs** for any API call failures
4. **Configure email** for proper SMTP delivery
5. **Add security features** (CSRF, rate limiting, etc.) before production
6. **Schedule automated invoice reminders** for unpaid invoices
7. **Implement doctor availability** validation for appointment booking

---
**Last Updated**: November 15, 2025
**Version**: 1.0 - Async Checkout & Payment Integration
