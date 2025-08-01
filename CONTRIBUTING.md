# Contributing to Artist Portfolio Management System

Thank you for your interest in contributing to the Artist Portfolio Management System! This document provides guidelines and information for contributors.

## 🚀 Getting Started

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7+ or MariaDB 10.2+
- Web server (Apache/Nginx)
- Git

### Development Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/artist-portfolio-management.git
   cd artist-portfolio-management
   ```

2. **Set up the database**
   - Create a MySQL database
   - Run `create_missing_tables.php` to set up the schema
   - Run `admin/setup_advanced_analytics.php` for analytics tables

3. **Configure the application**
   - Copy `config/config.php` and update database settings
   - Set proper file permissions for upload directories

## 🔧 Development Guidelines

### Code Style
- Follow PSR-4 autoloading standards
- Use meaningful variable and function names
- Comment complex logic thoroughly
- Maintain consistent indentation (4 spaces)

### Security
- Always use prepared statements for database queries
- Sanitize and validate all user inputs
- Implement proper authentication and authorization
- Use CSRF tokens for forms

### Database
- Use the existing Database singleton class
- Handle exceptions properly
- Use transactions for related operations

## 📝 Submitting Changes

### Pull Request Process
1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### Commit Messages
- Use clear and meaningful commit messages
- Follow conventional commit format when possible
- Reference issue numbers in commits

## 🐛 Bug Reports

When filing a bug report, please include:
- Detailed steps to reproduce
- Expected vs actual behavior
- PHP and MySQL versions
- Error messages or logs
- Screenshots if applicable

## 💡 Feature Requests

Before submitting a feature request:
- Check if it already exists in issues
- Provide a clear use case
- Consider the impact on existing functionality
- Be open to discussion and alternatives

## 📚 Documentation

- Update documentation for new features
- Keep README.md current
- Document configuration options
- Provide examples where helpful

## 🔒 Security Issues

If you discover a security vulnerability, please:
- **DO NOT** open a public issue
- Email security details privately
- Allow time for patches before disclosure

## 📞 Support

- Check existing documentation first
- Search closed issues for similar problems
- Join discussions in open issues
- Be respectful and constructive

---

Thank you for contributing to making this project better! 🎨
