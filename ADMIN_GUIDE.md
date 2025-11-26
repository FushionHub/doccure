# 🛡️ Doccure Admin Control Guide

## 👑 SUPER ADMIN CAPABILITIES

The Admin Panel (`/admin`) is the command center for the entire Doccure platform. It provides complete control over users, content, medical services, and AI configurations.

---

## 🚑 EMERGENCY MANAGEMENT

### Ambulance Fleet Control
- **View All Bookings**: Monitor active and past emergency requests.
- **Fleet Tracking**: Real-time map view of all ambulances.
- **Dispatch Override**: Manually assign ambulances to requests.
- **Status Updates**: Mark requests as Completed, Cancelled, or Critical.

### Patient Tracking
- **Live Map**: View real-time locations of all patients with active tracking.
- **Emergency Alerts**: Receive high-priority notifications for SOS triggers.
- **History**: Review movement history for emergency audits.

---

## 🏥 HOSPITAL NETWORK MANAGEMENT

### Hospital Database
- **Add/Edit Hospitals**: Manage the master list of hospitals.
- **Geo-Tagging**: Set latitude/longitude for map integration.
- **Specialty Tagging**: Define capabilities (e.g., Cardiac, Trauma, Burn Unit).
- **Status Control**: Activate/Deactivate hospitals in the network.

### Medical Records
- **Global Access**: View medical records from any connected hospital (with audit logging).
- **Import/Export**: Manually trigger record syncs.
- **Data Integrity**: Merge duplicate patient records.

---

## 🧠 AI & AUTOMATION CONTROL

### AI Model Configuration
- **Toggle Models**: Enable/Disable specific AI features (e.g., turn off Facial Login).
- **Confidence Thresholds**: Adjust sensitivity for X-Ray/Thermal analysis.
- **Voice Settings**: Configure supported voice commands.

### Content Management System (CMS)
- **Page Builder**: Create and edit all website pages.
- **Blog Manager**: Review and publish AI-generated articles.
- **SEO Manager**: Update meta tags and sitemap settings.

---

## 👥 USER MANAGEMENT

### Doctors
- **Verification**: Review and approve doctor applications.
- **Profile Editing**: Modify qualifications and specialties.
- **Schedule Override**: Manage doctor availability.

### Patients
- **Account Status**: Ban/Suspend users.
- **Health Data**: View health scores and risk factors.
- **Financials**: View transaction history.

---

## 📊 ANALYTICS & REPORTING

### Platform Stats
- **Revenue**: Track earnings from appointments and pharmacy.
- **Usage**: Monitor API calls and AI model usage.
- **Health Trends**: Aggregate population health data (anonymized).

### Technical Health
- **Error Logs**: View system errors and failed cron jobs.
- **Email Logs**: Monitor delivery rates.
- **Security Audit**: View login attempts and suspicious activity.

---

## 🛠️ SETTINGS

### General
- **Site Info**: Name, Logo, Contact Email.
- **Localization**: Timezone, Currency, Language.

### Integrations
- **Payment Gateways**: Configure API keys for PayPal, Paystack, etc.
- **SMS/Email**: SMTP and SMS provider settings.
- **Google Maps**: Update API Key.

---

**Access**: `http://localhost/doccure/admin`  
**Credentials**: `admin@doccure.com` / `admin123`
