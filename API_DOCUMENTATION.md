# Doccure API Documentation v1.0

## Base URL
```
https://yourdomain.com/api/v1
```

## Authentication
Include your API token in the request header:
```
Authorization: Bearer YOUR_API_TOKEN
```

Or as a query parameter:
```
?api_token=YOUR_API_TOKEN
```

---

## Endpoints

### 1. **GET /api/v1**
Get API status and version.

**Response:**
```json
{
  "message": "Welcome to Doccure API v1",
  "status": "active",
  "version": "1.0"
}
```

---

### 2. **GET /api/v1/doctors**
Retrieve list of doctors.

**Response:**
```json
[
  {
    "id": 1,
    "name": "Dr. Ruby Perrin",
    "bio": "Experienced dental specialist..."
  }
]
```

---

### 3. **GET /api/v1/appointments**
Retrieve recent appointments.

**Response:**
```json
[
  {
    "id": 1,
    "patient_id": 5,
    "doctor_id": 2,
    "scheduled_at": "2025-11-25 10:00:00",
    "status": "confirmed"
  }
]
```

---

### 4. **POST /api/v1/contact**
Submit contact/help desk message with AI response.

**Parameters:**
- `name` (required): Full name
- `email` (required): Email address
- `message` (required): Message content

**Response:**
```json
{
  "status": "success",
  "ai_response": "Thank you for contacting us..."
}
```

---

### 5. **POST /api/v1/ambulance/book**
Book an ambulance.

**Parameters:**
- `patient_id` (required): Patient ID
- `pickup_address` (required): Pickup location
- `destination` (required): Destination address
- `emergency_level` (optional): low, medium, high, critical

**Response:**
```json
{
  "status": "success",
  "booking_id": 123
}
```

---

### 6. **POST /api/v1/call/initiate**
Initiate P2P voice or video call.

**Parameters:**
- `caller_id` (required): Caller user ID
- `receiver_id` (required): Receiver user ID
- `call_type` (required): voice or video

**Response:**
```json
{
  "status": "success",
  "room_id": "room_abc123",
  "session_id": 456
}
```

---

### 7. **POST /api/v1/therapy**
Get AI therapist response for emotional/psychological support.

**Parameters:**
- `message` (required): Patient's message

**Response:**
```json
{
  "response": "I hear you. It's completely normal to feel this way..."
}
```

---

### 8. **POST /api/v1/dentist**
Get AI dentist consultation.

**Parameters:**
- `message` (required): Dental concern description

**Response:**
```json
{
  "response": "Tooth pain can indicate several issues..."
}
```

---

## Error Responses

All errors return appropriate HTTP status codes with JSON:

```json
{
  "error": "Error message description"
}
```

**Common Status Codes:**
- `200`: Success
- `400`: Bad Request (missing parameters)
- `401`: Unauthorized (invalid token)
- `404`: Not Found
- `500`: Server Error

---

## Rate Limiting
- 100 requests per minute per API token
- 1000 requests per hour per API token

---

## Webhooks
Configure webhooks to receive real-time notifications:
- Appointment confirmations
- Ambulance dispatch updates
- Call session events

**Webhook URL Configuration:**
```
POST /api/v1/webhooks/configure
{
  "url": "https://yourapp.com/webhook",
  "events": ["appointment.confirmed", "ambulance.dispatched"]
}
```

---

## SDKs & Libraries

### PHP
```php
$client = new DoccureAPI('YOUR_API_TOKEN');
$doctors = $client->getDoctors();
```

### JavaScript
```javascript
const doccure = new DoccureAPI('YOUR_API_TOKEN');
const response = await doccure.contact({
  name: 'John Doe',
  email: 'john@example.com',
  message: 'Need help'
});
```

### Python
```python
from doccure import DoccureAPI
client = DoccureAPI('YOUR_API_TOKEN')
ambulance = client.book_ambulance(
    patient_id=1,
    pickup='123 Main St',
    destination='City Hospital'
)
```

---

## Support
- Email: api@doccure.com
- Documentation: https://docs.doccure.com
- Status: https://status.doccure.com
