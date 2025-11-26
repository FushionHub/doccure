# 🤖 Doccure Automation & AI Guide

## ✅ COMPLETE AUTOMATION SUITE

This guide details all automated systems, AI agents, and background tasks running in the Doccure platform.

---

## 🧠 AI AGENTS & ENGINES

### 1. AI Health Engine
- **Function**: `healthEngineAnalysis()`
- **Trigger**: On-demand or Scheduled (Weekly)
- **Actions**:
  - Analyzes medical history, vitals, and lifestyle.
  - Calculates Health Score (0-100).
  - Identifies risk factors (e.g., smoking, high BMI).
  - Generates personalized health recommendations.
  - Suggests next checkup dates.

### 2. AI Voice Assistant
- **Function**: `processVoiceCommand()`
- **Trigger**: User Voice Input
- **Actions**:
  - Parses natural language commands.
  - Executes actions (Booking, Navigation, Emergency).
  - Provides spoken responses (Text-to-Speech).

### 3. AI Blog Publisher
- **Function**: `publishAIBlog()`
- **Trigger**: Weekly Cron Job
- **Actions**:
  - Selects trending health topic.
  - Generates SEO-optimized content.
  - Publishes to CMS.
  - Notifies subscribers.

### 4. AI Doctor
- **Function**: `aiDoctorConsultation()`
- **Trigger**: User Symptom Input
- **Actions**:
  - Analyzes symptoms against medical database.
  - Generates provisional diagnosis.
  - Creates automated prescriptions (for minor ailments).
  - Flags severe cases for human doctor review.

---

## ⚙️ SCHEDULED TASKS (CRON)

**File**: `cron/run-tasks.php`

### Daily Tasks
| Task | Function | Description |
|------|----------|-------------|
| **Appointment Reminders** | `sendAppointmentReminders()` | Sends email/SMS 24h before appointment. |
| **Health Reminders** | `sendHealthReminders()` | Reminds patients of upcoming checkups. |
| **Database Backup** | `performDatabaseBackup()` | Creates full SQL dump (30-day retention). |
| **Prescription Refills** | `checkRefills()` | Reminds patients when meds are running low. |

### Weekly Tasks
| Task | Function | Description |
|------|----------|-------------|
| **Pregnancy Tips** | `sendPregnancyTips()` | Sends week-specific advice to pregnant patients. |
| **AI Blog Publish** | `publishAIBlog()` | Auto-generates and posts health articles. |
| **Health Score Update** | `updateHealthScores()` | Re-calculates health scores for all patients. |

### Monthly Tasks
| Task | Function | Description |
|------|----------|-------------|
| **Data Cleanup** | `cleanupOldData()` | Removes expired sessions and old logs. |
| **Report Generation** | `generateMonthlyReports()` | Creates analytics reports for admins. |

---

## 🏥 MEDICAL RECORD AUTOMATION

### Universal Record Pulling
- **Trigger**: Patient Consent / Doctor Request
- **Process**:
  1. System queries connected hospitals via API.
  2. Fetches new Lab Results, Imaging, and Prescriptions.
  3. Normalizes data to FHIR standard.
  4. Merges into patient's central timeline.
  5. Notifies patient of new records.

---

## 🚑 EMERGENCY AUTOMATION

### Ambulance Dispatch System
- **Trigger**: Emergency Booking Request
- **Process**:
  1. **Locate**: Captures patient GPS coordinates.
  2. **Find**: Identifies nearest available ambulance and hospital.
  3. **Dispatch**: Sends request to ambulance driver app.
  4. **Track**: Enables real-time GPS tracking link.
  5. **Notify**: Alerts hospital emergency room of incoming patient.

---

## 📧 EMAIL & NOTIFICATION AUTOMATION

**File**: `cron/process-emails.php`

- **Queue System**: Processed every minute (Batch size: 50).
- **Retry Logic**: Failed emails retried 3 times before logging error.
- **Types**:
  - Transactional (Bookings, Orders).
  - Reminders (Appointments, Pills).
  - Marketing (Newsletters, Offers).
  - Emergency (Ambulance alerts).

---

## 🔧 CONFIGURATION

### Enabling/Disabling Tasks
Manage tasks via Database or Admin Panel:
```sql
-- Enable AI Blog
UPDATE automated_tasks SET is_active = 1 WHERE task_type = 'ai_blog_publish';

-- Disable Backups
UPDATE automated_tasks SET is_active = 0 WHERE task_type = 'database_backup';
```

### Cron Job Setup
**Windows**:
```
Task Scheduler -> Create Task -> Trigger: Daily/Hourly -> Action: php.exe run-tasks.php
```

**Linux**:
```bash
* * * * * /usr/bin/php /var/www/doccure/cron/run-tasks.php
```

---

**Status**: ✅ All Automation Systems Active  
**Last Updated**: November 26, 2025
