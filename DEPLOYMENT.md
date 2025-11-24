# Doccure Deployment Guide

## Table of Contents
1. [cPanel Hosting](#cpanel-hosting)
2. [Shared Hosting](#shared-hosting)
3. [VPS Deployment](#vps-deployment)
4. [Google Cloud Platform](#google-cloud-platform)
5. [AWS Deployment](#aws-deployment)
6. [Docker Deployment](#docker-deployment)

---

## cPanel Hosting

### Prerequisites
- cPanel account with PHP 8.0+
- MySQL database access
- SSH access (optional but recommended)

### Steps

1. **Upload Files**
   - Compress your project: `zip -r doccure.zip doccure/`
   - Upload via cPanel File Manager or FTP
   - Extract to `public_html/doccure/`

2. **Configure Database**
   - Create MySQL database via cPanel
   - Import `db.sql` using phpMyAdmin
   - Update `.env` with database credentials

3. **Set Document Root**
   - In cPanel, go to "Domains" → "Manage"
   - Set document root to `public_html/doccure/public`

4. **Configure .htaccess**
   ```apache
   <IfModule mod_rewrite.c>
       RewriteEngine On
       RewriteBase /
       RewriteCond %{REQUEST_FILENAME} !-f
       RewriteCond %{REQUEST_FILENAME} !-d
       RewriteRule ^(.*)$ index.php [QSA,L]
   </IfModule>
   ```

5. **Set Permissions**
   ```bash
   chmod -R 755 storage/
   chmod -R 755 public/assets/
   ```

6. **Install Composer Dependencies**
   ```bash
   cd public_html/doccure
   composer install --no-dev --optimize-autoloader
   ```

---

## Shared Hosting

### Steps

1. **Upload via FTP**
   - Use FileZilla or similar
   - Upload to `public_html/` or `www/`

2. **Database Setup**
   - Create database via hosting control panel
   - Import `db.sql`
   - Update `.env`

3. **Configure PHP Version**
   - Ensure PHP 8.0+ is selected in control panel
   - Enable required extensions: `pdo_mysql`, `mbstring`, `json`

4. **URL Rewriting**
   - Ensure `.htaccess` is uploaded
   - Test: `yourdomain.com/api/v1`

---

## VPS Deployment

### Prerequisites
- Ubuntu 20.04+ or CentOS 7+
- Root or sudo access

### Steps

1. **Install LAMP Stack**
   ```bash
   sudo apt update
   sudo apt install apache2 mysql-server php8.0 php8.0-mysql php8.0-mbstring php8.0-xml php8.0-curl
   ```

2. **Clone Repository**
   ```bash
   cd /var/www/html
   git clone https://github.com/yourusername/doccure.git
   cd doccure
   ```

3. **Install Dependencies**
   ```bash
   composer install
   ```

4. **Configure Apache**
   ```bash
   sudo nano /etc/apache2/sites-available/doccure.conf
   ```
   
   ```apache
   <VirtualHost *:80>
       ServerName yourdomain.com
       DocumentRoot /var/www/html/doccure/public

       <Directory /var/www/html/doccure/public>
           AllowOverride All
           Require all granted
       </Directory>

       ErrorLog ${APACHE_LOG_DIR}/doccure_error.log
       CustomLog ${APACHE_LOG_DIR}/doccure_access.log combined
   </VirtualHost>
   ```

5. **Enable Site**
   ```bash
   sudo a2ensite doccure.conf
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```

6. **Database Setup**
   ```bash
   mysql -u root -p
   CREATE DATABASE doccure;
   exit;
   mysql -u root -p doccure < db.sql
   ```

7. **Set Permissions**
   ```bash
   sudo chown -R www-data:www-data /var/www/html/doccure
   sudo chmod -R 755 /var/www/html/doccure
   ```

8. **SSL Certificate (Let's Encrypt)**
   ```bash
   sudo apt install certbot python3-certbot-apache
   sudo certbot --apache -d yourdomain.com
   ```

---

## Google Cloud Platform

### Using App Engine

1. **Install Google Cloud SDK**
   ```bash
   curl https://sdk.cloud.google.com | bash
   gcloud init
   ```

2. **Create `app.yaml`**
   ```yaml
   runtime: php80
   
   handlers:
   - url: /.*
     script: auto
   
   env_variables:
     APP_ENV: production
     DB_HOST: /cloudsql/PROJECT_ID:REGION:INSTANCE_NAME
   ```

3. **Deploy**
   ```bash
   gcloud app deploy
   ```

### Using Compute Engine

1. **Create VM Instance**
   ```bash
   gcloud compute instances create doccure-vm \
     --image-family=ubuntu-2004-lts \
     --image-project=ubuntu-os-cloud \
     --machine-type=e2-medium \
     --zone=us-central1-a
   ```

2. **SSH and Install**
   ```bash
   gcloud compute ssh doccure-vm
   # Follow VPS deployment steps
   ```

3. **Cloud SQL Setup**
   ```bash
   gcloud sql instances create doccure-db \
     --database-version=MYSQL_8_0 \
     --tier=db-f1-micro \
     --region=us-central1
   ```

---

## AWS Deployment

### Using EC2

1. **Launch EC2 Instance**
   - AMI: Ubuntu 20.04
   - Instance Type: t2.micro (or higher)
   - Security Group: Allow HTTP (80), HTTPS (443), SSH (22)

2. **Connect via SSH**
   ```bash
   ssh -i your-key.pem ubuntu@your-ec2-ip
   ```

3. **Follow VPS deployment steps**

### Using Elastic Beanstalk

1. **Install EB CLI**
   ```bash
   pip install awsebcli
   ```

2. **Initialize**
   ```bash
   eb init -p php-8.0 doccure-app
   ```

3. **Create Environment**
   ```bash
   eb create doccure-env
   ```

4. **Deploy**
   ```bash
   eb deploy
   ```

---

## Docker Deployment

### Dockerfile
```dockerfile
FROM php:8.0-apache

RUN docker-php-ext-install pdo_mysql

COPY . /var/www/html/
COPY public/.htaccess /var/www/html/.htaccess

RUN a2enmod rewrite

WORKDIR /var/www/html
RUN composer install --no-dev

EXPOSE 80
```

### docker-compose.yml
```yaml
version: '3.8'

services:
  app:
    build: .
    ports:
      - "8000:80"
    environment:
      DB_HOST: db
      DB_NAME: doccure
      DB_USER: root
      DB_PASS: password
    depends_on:
      - db

  db:
    image: mysql:8.0
    environment:
      MYSQL_ROOT_PASSWORD: password
      MYSQL_DATABASE: doccure
    volumes:
      - ./db.sql:/docker-entrypoint-initdb.d/db.sql
```

### Deploy
```bash
docker-compose up -d
```

---

## Post-Deployment Checklist

- [ ] Test all routes: `/`, `/api/v1`, `/chat`, `/camera/session`
- [ ] Verify database connection
- [ ] Test PWA installation
- [ ] Configure SSL certificate
- [ ] Set up cron jobs for scheduled tasks
- [ ] Configure email sending (SMTP)
- [ ] Test payment gateways (Paystack, Flutterwave)
- [ ] Enable error logging
- [ ] Set up monitoring (New Relic, DataDog)
- [ ] Configure backups

---

## Troubleshooting

### 500 Internal Server Error
- Check Apache error logs: `tail -f /var/log/apache2/error.log`
- Verify `.htaccess` is present
- Check file permissions

### Database Connection Failed
- Verify `.env` credentials
- Test MySQL connection: `mysql -u username -p`
- Check firewall rules

### Composer Dependencies Missing
```bash
composer install
composer dump-autoload
```

---

## Performance Optimization

1. **Enable OPcache**
   ```ini
   opcache.enable=1
   opcache.memory_consumption=128
   opcache.max_accelerated_files=10000
   ```

2. **Use CDN**
   - CloudFlare
   - AWS CloudFront

3. **Database Indexing**
   ```sql
   CREATE INDEX idx_user_email ON users(email);
   CREATE INDEX idx_appointments_date ON appointments(scheduled_at);
   ```

4. **Caching**
   - Redis or Memcached
   - Browser caching via `.htaccess`

---

## Support
For deployment issues, contact: devops@doccure.com
