# TrackPro System - Professional Courier & Freight Management

![License](https://img.shields.io/badge/license-MIT-blue.svg)
![Language](https://img.shields.io/badge/language-PHP-8892BF.svg)

A comprehensive, full-featured courier and shipping management system with real-time tracking, admin console, and customer portal.

> 🎯 **Looking for a demo?** This is a production-ready system demonstrating enterprise-level PHP development, database design, and full-stack architecture. Perfect for roles requiring backend expertise, API design, and business logic implementation.

---

## 📸 Screenshots & Demo

| Feature | Description |
|---------|-------------|
| 🏠 **Landing Page** | Professional hero section with service overview and quick tracking box |
| 📊 **Admin Dashboard** | Real-time KPIs, shipment analytics, driver performance metrics |
| 🎫 **Shipment Management** | Create, edit, track, and manage shipments with bulk operations |
| 🗺️ **Tracking Interface** | Real-time package tracking with timeline events and location map |
| ⚙️ **Settings Panel** | Email/SMS configuration, pricing rules, system settings |

**Live Demo Links:** *(Add deployed instance URLs here — e.g., Heroku, AWS, or local instructions)*
- Main Site: `http://localhost/CourierPro/`
- Admin Panel: `http://localhost/CourierPro/admin/`

---

## ⚡ Quick Start

Get TrackPro System running in 3 steps:

```bash
# 1. Clone and navigate
git clone https://github.com/barba4real/CourierPro.git
cd CourierPro

# 2. Import database schema
mysql -u root -p courier_pro < database/schema.sql

# 3. Update database credentials and run
# Edit config/database.php with your MySQL credentials, then visit:
# http://localhost/CourierPro/
```

**Requirements:** PHP 8.0+, MySQL 5.7+, XAMPP/WAMP/LAMP  
**Time to Setup:** ~5 minutes

---

## 🚀 Features

### Core Functionality
- **Multi-Modal Shipping**: Document, Package, and Freight services
- **Service Types**: Standard, Express, Overnight, Same-day delivery
- **Real-Time Tracking**: GPS-enabled tracking with timeline events
- **Route Optimization**: Smart routing and driver assignment
- **Payment Integration**: Multiple payment methods support
- **Notification System**: SMS, Email, and Push notifications

### Admin Console
- **Dashboard**: Comprehensive analytics and KPIs
- **Shipment Management**: Create, track, and manage all shipments
- **Driver Management**: Fleet and driver performance tracking
- **Route Planning**: Optimize delivery routes
- **Financial Reports**: Revenue, costs, and profit analysis
- **Customer Management**: Complete customer database

### Customer Portal
- **Shipment Tracking**: Real-time package tracking
- **Booking System**: Easy shipment creation
- **History**: Complete shipment history
- **Notifications**: Delivery updates and alerts
- **Invoice Management**: Payment and billing

### API Integration
- **RESTful APIs**: Complete API for third-party integrations
- **Webhook Support**: Real-time event notifications
- **Mobile App Ready**: APIs designed for mobile applications
- **Documentation**: Comprehensive API documentation

## 🛠 Technology Stack

- **Backend**: PHP 8.2+ with PDO
- **Database**: MySQL 8.0
- **Frontend**: Bootstrap 5, JavaScript
 - **Repo**: https://github.com/barba4real/CourierPro (proposed)
- **APIs**: RESTful with JSON responses
- **Maps**: Google Maps API integration ready
- **Notifications**: Email/SMS gateway integration
- **Security**: Password hashing, SQL injection protection

## 📋 Installation

### Prerequisites
- XAMPP/WAMP/LAMP server
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Web browser

### Setup Steps

1. **Clone/Download** the project to your web server directory:
   ```
   C:\xampp\htdocs\CourierPro\
   ```

2. **Database Setup**:
   - Open phpMyAdmin or MySQL command line
   - Import the database schema:
   ```sql
   source C:\xampp\htdocs\CourierPro\database\schema.sql
   ```

3. **Configuration**:
   - Update database credentials in `config/database.php`
   - Configure email/SMS settings (if needed)

4. **Access the System**:
   - Main Site: `http://localhost/CourierPro/`
   - Admin Panel: `http://localhost/CourierPro/admin/`
   - Customer Portal: `http://localhost/CourierPro/customer/`

### Default Login (Demo only)
- **Note**: The project does not include secure production credentials. The "admin@courierpro.com / password" entry previously shown was for local demo/testing only and has been removed for security.

To create an admin user for local testing, either register a new user through the app (if registration is enabled) or insert one into the `users` table and set a hashed password with PHP's `password_hash()` function. Always change default credentials before deploying to production.

## 📁 Project Structure

```
CourierPro/
├── admin/                  # Admin console
│   ├── dashboard.php      # Main admin dashboard
│   ├── create-shipment.php # Create new shipments
│   ├── shipments.php      # Manage all shipments
│   └── index.php          # Admin login
├── api/                   # REST API endpoints
│   └── tracking.php       # Tracking API
├── customer/              # Customer portal
│   ├── track.php          # Package tracking
│   └── index.php          # Customer dashboard
├── config/                # Configuration files
│   └── database.php       # Database connection
├── database/              # Database files
│   └── schema.sql         # Database structure
├── includes/              # Core functions
│   └── functions.php      # Main system functions
├── assets/                # Static assets (CSS, JS, images)
└── index.php             # Main landing page
```

## 🏗️ System Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                      CLIENT LAYER                               │
├─────────────────┬─────────────────┬─────────────────────────────┤
│  Landing Page   │  Admin Console  │  Customer Portal            │
│  (Bootstrap 5)  │  (Dashboard)    │  (Tracking, Booking)        │
└────────┬────────┴────────┬────────┴─────────────────┬───────────┘
         │                 │                          │
         └─────────────────┼──────────────────────────┘
                           │ HTTP Requests
         ┌─────────────────▼──────────────────────────┐
         │      ROUTING & REQUEST HANDLING            │
         │  (.htaccess, index.php, routing logic)     │
         └─────────────────┬──────────────────────────┘
                           │
         ┌─────────────────▼──────────────────────────┐
         │    CORE APPLICATION LAYER (PHP)            │
         ├─────────────────────────────────────────────┤
         │  ✓ CourierSystem Class                      │
         │  ✓ TrackingAPI Class                        │
         │  ✓ Database Connection (PDO)               │
         │  ✓ Security Functions (CSRF, Hashing)      │
         │  ✓ Business Logic (Shipments, Routes)      │
         └─────────────────┬──────────────────────────┘
                           │
         ┌─────────────────▼──────────────────────────┐
         │   REST API LAYER (/api/tracking.php)       │
         │  (JSON responses, third-party integration) │
         └─────────────────┬──────────────────────────┘
                           │
         ┌─────────────────▼──────────────────────────┐
         │    DATABASE LAYER (MySQL 8.0)              │
         ├─────────────────────────────────────────────┤
         │  • users (admins, drivers, customers)       │
         │  • shipments (tracking, status)             │
         │  • tracking_events (real-time updates)      │
         │  • routes (optimization)                    │
         │  • payments (transactions)                  │
         │  • vehicles & drivers (fleet mgmt)          │
         └─────────────────────────────────────────────┘
```

**Key Design Patterns:**
- **MVC-like Structure**: Controllers (pages), Models (classes), Views (templates)
- **PDO Database Layer**: Prepared statements for SQL injection protection
- **Modular Components**: Reusable classes and functions
- **REST API**: Stateless endpoints for third-party integrations

---

## 🔧 Key Components

### Database Schema
- **users**: Customers, drivers, admins
- **shipments**: Main shipment records
- **tracking_events**: Real-time tracking updates
- **addresses**: Pickup and delivery locations
- **routes**: Delivery route planning
- **vehicles**: Fleet management
- **payments**: Transaction records
- **pricing_rules**: Dynamic pricing engine

### Core Classes
- **CourierSystem**: Main system functionality
- **TrackingAPI**: REST API for tracking
- **Database**: Database connection management

### Security Features
- Password hashing (bcrypt)
- SQL injection protection (PDO prepared statements)
- Input sanitization
- Session management
- Role-based access control

## 🚀 Advanced Features (Implementation Ready)

### Real-Time Tracking
- GPS coordinate tracking
- WebSocket connections for live updates
- Google Maps integration
- Geofencing alerts

### Route Optimization
- AI-powered route planning
- Traffic-aware routing
- Multi-stop optimization
- Fuel efficiency calculations

### Business Intelligence
- Performance analytics
- Revenue reporting
- Customer insights
- Operational metrics

### Mobile Applications
- Driver mobile app (React Native ready)
- Customer mobile app
- Barcode/QR code scanning
- Offline capability

### Integration Capabilities
- Third-party carrier APIs
- E-commerce platform plugins
- ERP system integration
- Accounting software sync

## 📊 API Documentation

### Tracking API Endpoints

#### Get Shipment Tracking
```
GET /api/tracking.php?tracking=CP20241201001
```

#### Update Shipment Status
```
POST /api/tracking.php
{
  "action": "update_status",
  "shipment_id": 123,
  "status": "in_transit",
  "description": "Package is on the way"
}
```

#### Add Tracking Event
```
POST /api/tracking.php
{
  "action": "add_event",
  "shipment_id": 123,
  "status": "checkpoint_passed",
  "description": "Package passed checkpoint",
  "location": "Distribution Center",
  "latitude": 40.7128,
  "longitude": -74.0060
}
```

## 📊 API Documentation

### Base URL
```
http://localhost/CourierPro/api/tracking.php
```

### Overview
The REST API is designed for third-party integrations, mobile apps, and external systems. All responses are JSON-formatted.

### Authentication
Currently, basic authentication via query parameters. (For production, implement OAuth2 or API keys)

### Core Endpoints

#### 1️⃣ Get Shipment Tracking
**Retrieve real-time tracking information for a shipment**

```
GET /api/tracking.php?tracking=CP20241201001
```

**Response:**
```json
{
  "status": "in_transit",
  "tracking_number": "CP20241201001",
  "current_location": "Distribution Center, Lagos",
  "estimated_delivery": "2024-12-05",
  "events": [
    {
      "timestamp": "2024-12-01 14:30:00",
      "status": "picked_up",
      "description": "Package picked up from sender",
      "location": "Lekki, Lagos"
    },
    {
      "timestamp": "2024-12-02 08:00:00",
      "status": "in_transit",
      "description": "Package in transit",
      "location": "Ikorodu, Lagos"
    }
  ]
}
```

#### 2️⃣ Create New Shipment
**Create a new shipment in the system**

```
POST /api/tracking.php
Content-Type: application/json
```

**Request Body:**
```json
{
  "action": "create_shipment",
  "pickup_location": "123 Main St, Lagos",
  "delivery_location": "456 Oak Ave, Ibadan",
  "recipient_name": "John Doe",
  "recipient_phone": "08012345678",
  "package_description": "Electronic goods",
  "weight": "2.5kg",
  "service_type": "express",
  "amount": "5000.00"
}
```

**Response:**
```json
{
  "success": true,
  "tracking_number": "CP20241202005",
  "shipment_id": 456,
  "message": "Shipment created successfully"
}
```

#### 3️⃣ Update Shipment Status
**Update shipment progress (admin/driver only)**

```
POST /api/tracking.php
Content-Type: application/json
```

**Request Body:**
```json
{
  "action": "update_status",
  "shipment_id": 456,
  "status": "out_for_delivery",
  "description": "Driver is on the way",
  "latitude": 6.5244,
  "longitude": 3.3792
}
```

**Response:**
```json
{
  "success": true,
  "message": "Shipment status updated"
}
```

#### 4️⃣ Add Tracking Event
**Log a new tracking event for real-time updates**

```
POST /api/tracking.php
Content-Type: application/json
```

**Request Body:**
```json
{
  "action": "add_event",
  "shipment_id": 456,
  "status": "checkpoint_passed",
  "description": "Package passed checkpoint in Mowe",
  "location": "Mowe, Ogun State",
  "latitude": 6.6520,
  "longitude": 3.3535
}
```

**Response:**
```json
{
  "success": true,
  "event_id": 789,
  "timestamp": "2024-12-02 15:45:00"
}
```

### Error Handling

All errors return appropriate HTTP status codes and JSON responses:

```json
{
  "success": false,
  "error": "Shipment not found",
  "code": 404
}
```

### Rate Limiting
- No rate limiting currently implemented (add for production)
- Recommended: 100 requests per minute per API key

---

## 🌍 Deployment Guide

### Option 1: Heroku Deployment

**Prerequisites:** Heroku CLI, ClearDB MySQL add-on

```bash
# 1. Login to Heroku
heroku login

# 2. Create a new Heroku app
heroku create courier-pro-app

# 3. Add MySQL database
heroku addons:create cleardb:ignite

# 4. Get database credentials
heroku config | grep CLEARDB_DATABASE_URL

# 5. Update config/database.php with Heroku credentials
# Parse the ClearDB URL and extract host, username, password, dbname

# 6. Push to Heroku
git push heroku main

# 7. Run database migration
heroku run "mysql -h<host> -u<user> -p<password> <dbname> < database/schema.sql"

# 8. Access your app
heroku open
```

**Heroku App URL:** `https://courier-pro-app.herokuapp.com`

---

### Option 2: AWS Deployment (EC2 + RDS)

**Prerequisites:** AWS Account, EC2 instance (Ubuntu 22.04), RDS MySQL instance

#### Step 1: Set up EC2 Instance
```bash
# SSH into EC2
ssh -i your-key.pem ubuntu@your-ec2-ip

# Update system
sudo apt update && sudo apt upgrade -y

# Install PHP and Apache
sudo apt install php php-mysql apache2 -y

# Enable Apache modules
sudo a2enmod rewrite

# Start Apache
sudo systemctl start apache2
sudo systemctl enable apache2
```

#### Step 2: Deploy CourierPro
```bash
# Navigate to web root
cd /var/www/html

# Clone the repository
git clone https://github.com/barba4real/CourierPro.git

# Set permissions
sudo chown -R www-data:www-data CourierPro
sudo chmod -R 755 CourierPro

# Update database config with RDS endpoint
nano CourierPro/config/database.php
# Update: host = RDS endpoint, username = RDS username, password = RDS password
```

#### Step 3: Configure RDS MySQL
```bash
# Connect to RDS
mysql -h <RDS-endpoint> -u admin -p -e "CREATE DATABASE courier_pro;"

# Import schema
mysql -h <RDS-endpoint> -u admin -p courier_pro < CourierPro/database/schema.sql
```

#### Step 4: Configure Apache Virtual Host
```bash
# Create virtual host config
sudo nano /etc/apache2/sites-available/courier-pro.conf

# Add:
<VirtualHost *:80>
    ServerName your-domain.com
    ServerAdmin admin@your-domain.com
    DocumentRoot /var/www/html/CourierPro
    
    <Directory /var/www/html/CourierPro>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>

# Enable site and restart Apache
sudo a2ensite courier-pro.conf
sudo systemctl reload apache2
```

#### Step 5: Enable HTTPS (SSL/TLS)
```bash
# Install Certbot
sudo apt install certbot python3-certbot-apache -y

# Get SSL certificate (Let's Encrypt)
sudo certbot --apache -d your-domain.com

# Auto-renewal
sudo systemctl start certbot.timer
```

**AWS App URL:** `https://your-domain.com`

---

### Option 3: cPanel/Shared Hosting

1. Upload files via FTP/File Manager to `public_html`
2. Create MySQL database via cPanel
3. Import `database/schema.sql` using phpMyAdmin
4. Update `config/database.php` with hosting credentials
5. Access via: `https://your-domain.com`

---

### Production Checklist

- [ ] **Database:** Set strong MySQL credentials, enable backups
- [ ] **PHP:** Update to PHP 8.2+, disable error display
- [ ] **HTTPS:** Enable SSL/TLS certificate
- [ ] **Config:** Update `config/database.php` with production credentials
- [ ] **Email:** Configure SMTP for notifications
- [ ] **Security:** Set proper file permissions (755 for dirs, 644 for files)
- [ ] **Logging:** Enable error logging to file
- [ ] **Monitoring:** Set up uptime monitoring and alerts
- [ ] **Performance:** Enable database query caching, use CDN for assets
- [ ] **Backup:** Implement automated daily database backups

---

## 🔒 Security Considerations

- All passwords are hashed using PHP's password_hash()
- SQL queries use prepared statements
- Input validation and sanitization
- Session security measures
- HTTPS recommended for production
- Regular security updates

## 🚀 Deployment

### Production Checklist
- [ ] Update database credentials
- [ ] Enable HTTPS
- [ ] Configure email/SMS gateways
- [ ] Set up backup procedures
- [ ] Configure monitoring
- [ ] Update API keys (Google Maps, etc.)
- [ ] Set proper file permissions
- [ ] Enable error logging

### Performance Optimization
- Database indexing
- Query optimization
- Caching implementation (Redis)
- CDN for static assets
- Image optimization
- Minification of CSS/JS

## 📈 Scalability

The system is designed for scalability:
- Modular architecture
- API-first design
- Database optimization
- Microservices ready
- Load balancer compatible
- Cloud deployment ready

## 🤝 Contributing

1. Fork the repository
2. Create feature branch
3. Commit changes
4. Push to branch
5. Create Pull Request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 📞 Support & Contact

**Developer:** Dave Oluwafemi - Full Stack Developer  
**Company:** Endless Pro Solutions  
**Experience:** 7+ Years in Web Application Development  

### 🤝 Professional Inquiries
- **Email:** [daveoluwafemi6@gmail.com](mailto:daveoluwafemi6@gmail.com)
- **LinkedIn:** [Dave Oluwafemi](https://www.linkedin.com/in/dave-oluwafemi-53b716132/)
- **WhatsApp:** [+234 813 116 5878](https://wa.me/2348131165878)
- **GitHub:** [@barba4real](https://github.com/barba4real)

### 💼 Available for:
- Full-time remote positions
- Contract development work
- Freelance projects
- Technical consultations

### 🛠️ Skills Demonstrated in This Project:
- **Backend:** PHP 8.2+, MySQL, RESTful APIs
- **Frontend:** Bootstrap 5, JavaScript, Responsive Design
- **Architecture:** MVC Pattern, Database Design, Security Implementation
- **Features:** Real-time tracking, Admin dashboards, Multi-user systems

### 📋 Project Support
- **Issues:** [GitHub Issues](https://github.com/barba4real/CourierPro/issues)
- **Documentation:** See SETUP.md for installation guide
- **Custom Development:** Contact for modifications or similar projects

## 🎯 Roadmap

### Phase 1 (Current)
- ✅ Core system functionality
- ✅ Basic tracking system
- ✅ Admin dashboard
- ✅ Customer portal

### Phase 2 (Next)
- [ ] Mobile applications
- [ ] Advanced analytics
- [ ] Route optimization
- [ ] Payment gateway integration

### Phase 3 (Future)
- [ ] AI-powered features
- [ ] IoT integration
- [ ] Blockchain tracking
- [ ] Advanced reporting

---

**TrackPro System** - Professional shipping management made simple.