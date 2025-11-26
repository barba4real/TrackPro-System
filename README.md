# CourierPro - Professional Courier & Freight Management System

![License](https://img.shields.io/badge/license-MIT-blue.svg)
![Language](https://img.shields.io/badge/language-PHP-8892BF.svg)

A comprehensive, full-featured courier and shipping management system with real-time tracking, admin console, and customer portal.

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

**CourierPro** - Professional shipping management made simple.