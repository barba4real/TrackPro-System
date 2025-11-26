# CourierPro Setup Guide

## Quick Start

### 1. Clone Repository
```bash
git clone https://github.com/yourusername/CourierPro.git
cd CourierPro
```

### 2. Database Configuration
1. Copy `config/database.sample.php` to `config/database.php`
2. Update database credentials in `config/database.php`:
```php
private $host = 'localhost';
private $dbname = 'courier_pro';
private $username = 'your_username';
private $password = 'your_password';
```

### 3. Database Setup
1. Create MySQL database named `courier_pro`
2. Import the schema:
```sql
source database/schema.sql
```

### 4. Web Server Setup
- Place in web server directory (e.g., `htdocs`, `www`, `public_html`)
- Ensure PHP 8.0+ and MySQL 5.7+ are installed
- Make sure `mod_rewrite` is enabled for Apache

### 5. Access Application
- Main Site: `http://localhost/CourierPro/`
- Admin Panel: `http://localhost/CourierPro/admin/`

Important: There are no secure default admin credentials in the repository. If you need an admin account for local testing, create one manually (via the application registration flow or by inserting a user into the `users` table). Use `password_hash()` to generate the password hash. Change any credentials before deploying to production.

## Production Deployment

### Security Checklist
- [ ] Change default admin credentials
- [ ] Update database credentials
- [ ] Enable HTTPS
- [ ] Set proper file permissions
- [ ] Configure error logging
- [ ] Remove development files

### Performance Optimization
- [ ] Enable PHP OPcache
- [ ] Configure database indexing
- [ ] Set up caching (Redis/Memcached)
- [ ] Optimize images
- [ ] Minify CSS/JS

## Features Overview

✅ **Implemented**
- Multi-modal shipping management
- Real-time tracking system
- Admin dashboard with analytics
- Customer portal
- RESTful API endpoints
- Responsive design
- Security features (password hashing, SQL injection protection)

🚧 **Ready for Implementation**
- Payment gateway integration
- SMS/Email notifications
- Google Maps integration
- Mobile applications
- Advanced analytics
- Route optimization

## API Documentation

### Tracking API
```bash
# Get shipment status
GET /api/tracking.php?tracking=CP20241201001

# Update shipment status
POST /api/tracking.php
{
  "action": "update_status",
  "shipment_id": 123,
  "status": "in_transit"
}
```

## Support

For issues and questions:
- Create GitHub Issues
- Check documentation in `/docs`
- Review code comments for implementation details

## License

MIT License - See LICENSE file for details