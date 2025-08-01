# Project Structure

This document outlines the directory structure and organization of the Artist Portfolio Management System.

## 📁 Root Directory Structure

```
artist-portfolio-management/
├── 📁 admin/                     # Admin panel and management interface
│   ├── 📁 includes/              # Admin-specific includes
│   ├── 📁 uploads/               # Admin upload handling
│   ├── analytics.php             # Analytics dashboard
│   ├── artists.php               # Artist management
│   ├── debug_analytics.php       # Analytics debugging
│   ├── generate_test_data.php    # Test data generation
│   ├── heatmap.php               # Heatmap analytics
│   ├── index.php                 # Admin dashboard
│   ├── login.php                 # Admin login
│   ├── logout.php                # Admin logout
│   ├── qr_codes.php              # QR code management
│   └── setup_advanced_analytics.php # Analytics setup
├── 📁 assets/                    # Static assets
│   ├── 📁 css/                   # Stylesheets
│   │   ├── stormi-palette.css    # Custom color palette
│   │   └── style.css             # Main styles
│   └── 📁 js/                    # JavaScript files
│       ├── advanced-analytics.js # Analytics tracking
│       └── app.js                # Main application JS
├── 📁 classes/                   # PHP classes (PSR-4)
│   ├── Analytics.php             # Analytics tracking system
│   ├── Auth.php                  # Authentication management
│   ├── Language.php              # Multi-language support
│   └── QRCodeGenerator.php       # QR code generation
├── 📁 config/                    # Configuration files
│   ├── config.php                # Main configuration
│   ├── database.php              # Database connection
│   ├── db_config.php             # Additional DB config
│   └── installed.lock            # Installation lock file
├── 📁 includes/                  # Shared include files
│   ├── analytics_endpoints.php   # Analytics API endpoints
│   ├── demographics_modal.php    # Demographics modal
│   ├── footer.php                # Site footer
│   ├── header.php                # Site header
│   ├── qr_track.php              # QR tracking
│   └── update_demographics.php   # Demographics update
├── 📁 public/                    # Public-facing pages
│   ├── artist.php                # Artist profile page
│   └── home.php                  # Home page
├── 📁 uploads/                   # Upload directories
│   ├── 📁 artists/               # Artist avatar images
│   │   └── .gitkeep              # Git placeholder
│   ├── 📁 gallery/               # Gallery images
│   │   └── .gitkeep              # Git placeholder
│   └── 📁 qr_codes/              # Generated QR codes
│       └── .gitkeep              # Git placeholder
├── 📄 .gitignore                 # Git ignore rules
├── 📄 CHANGELOG.md               # Version history
├── 📄 CONTRIBUTING.md            # Contribution guidelines
├── 📄 DASHBOARD_FIXES_SUMMARY.md # Dashboard fixes log
├── 📄 INSTALLATION.md            # Installation guide
├── 📄 LICENSE                    # MIT License
├── 📄 README.md                  # Project documentation
├── 📄 STORMI_COLOR_IMPLEMENTATION.md # Color system docs
├── 📄 composer.json              # PHP dependencies
├── 📄 create_missing_tables.php  # Database setup script
└── 📄 index.php                  # Main entry point
```

## 🔧 Core Components

### Admin Panel (`/admin/`)
The administrative interface for managing the entire system:
- **Dashboard**: Overview statistics and recent activity
- **Artist Management**: Create, edit, delete artist profiles
- **Analytics**: Comprehensive analytics dashboard with insights
- **QR Codes**: Generate and manage QR codes
- **Debug Tools**: Analytics debugging and test data generation

### Classes (`/classes/`)
Object-oriented PHP classes following PSR-4 autoloading:
- **Analytics**: Tracks visits, user journeys, and interactions
- **Auth**: Handles authentication and session management
- **Language**: Manages multi-language content
- **QRCodeGenerator**: Generates QR codes with tracking

### Configuration (`/config/`)
System configuration and database connections:
- **config.php**: Main configuration constants
- **database.php**: Singleton database connection class
- **installed.lock**: Prevents reinstallation

### Assets (`/assets/`)
Frontend resources:
- **CSS**: Bulma framework with custom Stormi palette
- **JavaScript**: Analytics tracking and UI interactions

### Public Interface (`/public/`)
User-facing pages:
- **artist.php**: Individual artist portfolio pages
- **home.php**: Homepage with features overview

### Uploads (`/uploads/`)
File storage directories:
- **artists/**: Artist avatar images
- **gallery/**: Gallery artwork images
- **qr_codes/**: Generated QR code images

## 🗄️ Database Schema

### Core Tables
- `artists` - Artist profiles and basic information
- `artist_translations` - Multi-language content
- `artist_galleries` - Gallery images and metadata
- `admin_users` - Administrative user accounts
- `languages` - Supported languages
- `qr_codes` - QR code management

### Analytics Tables
- `analytics_visits` - Basic visit tracking
- `analytics_sessions` - User session data
- `analytics_user_journeys` - User behavior tracking
- `analytics_gallery_interactions` - Gallery interaction events
- `analytics_social_clicks` - Social media click tracking
- `analytics_conversion_funnels` - Conversion tracking
- `analytics_heatmap_data` - Heatmap interaction data
- `analytics_page_performance` - Page performance metrics

## 🔐 Security Considerations

### File Permissions
- Configuration files: `600` (owner read/write only)
- Upload directories: `755` (owner full, group/other read/execute)
- PHP files: `644` (owner read/write, group/other read)

### Upload Security
- File type validation using ALLOWED_EXTENSIONS
- File size limits via MAX_FILE_SIZE
- Upload directory isolation
- PHP execution prevention in upload directories

### Database Security
- PDO prepared statements throughout
- Input validation and sanitization
- Error handling without information disclosure

## 🚀 Development Workflow

### Adding New Features
1. Create feature branch from main
2. Add classes in `/classes/` if needed
3. Update database schema if required
4. Add admin interface in `/admin/`
5. Update public interface in `/public/`
6. Add tests and documentation
7. Submit pull request

### Database Changes
1. Create migration script
2. Update `create_missing_tables.php`
3. Test on clean installation
4. Document schema changes

### Frontend Changes
1. Update CSS in `/assets/css/`
2. Add JavaScript in `/assets/js/`
3. Maintain responsive design
4. Follow Stormi color palette

## 📈 Performance Considerations

### Database Optimization
- Indexed columns for frequent queries
- Efficient JOIN operations
- Proper data types and sizes
- Query result caching where appropriate

### File Handling
- Image optimization on upload
- CDN-ready structure
- Efficient file serving
- Cleanup of old files

### Frontend Performance
- Minified CSS/JS in production
- Image lazy loading
- Optimized asset delivery
- Mobile-first responsive design

---

This structure provides a solid foundation for scalability and maintainability while keeping the codebase organized and secure.
