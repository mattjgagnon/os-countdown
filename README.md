# OS Countdown App

A simple, personal countdown application for events and appointments built with PHP 8.3, Slim Framework, and a clean web interface.

## 🚀 Features

- **Simple Countdown Management**: Create, view, edit, and delete countdowns
- **Real-time Display**: Live countdown timers that update automatically
- **Clean Web Interface**: Modern, responsive UI built with HTML, CSS, and JavaScript
- **RESTful API**: Full CRUD operations via JSON API
- **Local Storage**: Data stored in JSON files (no database required)
- **100% Test Coverage**: Comprehensive unit and integration tests
- **Docker Environment**: Consistent development environment

## 🏗️ Architecture

The application follows the **MVC pattern** with clean separation of concerns:

### Core Components

- **Models**: Pure data objects with focused responsibilities
  - `Countdown` - Data model
  - `CountdownValidator` - Validation logic
  - `CountdownTimeCalculator` - Time calculations
  - `CountdownSerializer` - JSON serialization
  - `ValidationResult` - Validation results

- **Controllers**: Handle HTTP requests and responses
  - `CountdownController` - API endpoints

- **Repositories**: Data persistence layer
  - `JsonCountdownRepository` - JSON file storage

### Technology Stack

- **Backend**: PHP 8.3 with Slim Framework 4
- **Frontend**: HTML5, CSS3, Vanilla JavaScript
- **Testing**: PHPUnit with 100% code coverage
- **Containerization**: Docker with PHP-FPM and Nginx
- **Development**: Test-Driven Development (TDD) approach

## 📋 Prerequisites

- Docker and Docker Compose
- Make (optional, for using Makefile commands)

## 🛠️ Installation & Setup

### Quick Start

1. **Clone the repository**:
   ```bash
   git clone <repository-url>
   cd os-countdown
   ```

2. **Install and start the application**:
   ```bash
   make install
   ```

3. **Access the application**:
   - Web Interface: http://localhost
   - API Base URL: http://localhost/api/countdowns

### Manual Setup

If you prefer not to use the Makefile:

1. **Build and start Docker containers**:
   ```bash
   docker compose -f docker/docker-compose.yml build
   docker compose -f docker/docker-compose.yml up -d
   ```

2. **Install dependencies**:
   ```bash
   docker compose -f docker/docker-compose.yml exec app composer install
   ```

3. **Access the application**:
   - Web Interface: http://localhost
   - API Base URL: http://localhost/api/countdowns

## 🧪 Testing

The application maintains **100% test coverage** across all classes.

### Running Tests

```bash
# Run all tests with coverage
make test

# Run specific test suites
make test-unit          # Unit tests only
make test-integration   # Integration tests only
make test-feature       # Feature tests only

# Generate HTML coverage report
make test-html
```

### Test Structure

- **Unit Tests** (`tests/Unit/`): Test individual classes in isolation
- **Integration Tests** (`tests/Integration/`): Test API endpoints and data flow
- **Feature Tests** (`tests/Feature/`): Test complete user workflows

### Test Coverage

The application achieves 100% code coverage across:
- ✅ All Models (Countdown, Validator, Calculator, Serializer)
- ✅ Controllers
- ✅ Repositories
- ✅ Business Logic

## 📖 Usage

### Web Interface

1. **View Countdowns**: See all your countdowns with real-time displays
2. **Create Countdown**: Click "Add Countdown" and fill in the details
3. **Edit Countdown**: Click the edit button to modify existing countdowns
4. **Delete Countdown**: Click the delete button to remove countdowns

### API Endpoints

#### List All Countdowns
```bash
GET /api/countdowns
```

#### Create Countdown
```bash
POST /api/countdowns
Content-Type: application/json

{
    "title": "My Event",
    "description": "Important event",
    "target_date": "2025-12-31 23:59:59"
}
```

#### Get Countdown
```bash
GET /api/countdowns/{id}
```

#### Update Countdown
```bash
PUT /api/countdowns/{id}
Content-Type: application/json

{
    "title": "Updated Event",
    "description": "Updated description",
    "target_date": "2025-12-31 23:59:59"
}
```

#### Delete Countdown
```bash
DELETE /api/countdowns/{id}
```

## 🛠️ Development

### Development Workflow

1. **Start development environment**:
   ```bash
   make dev
   ```

2. **Access container shell**:
   ```bash
   make shell
   ```

3. **Run tests during development**:
   ```bash
   make test-unit    # Quick unit tests
   make test         # Full test suite
   ```

### Code Quality

The application follows **Clean Code principles**:

- **Single Responsibility Principle**: Each class has one reason to change
- **Test-Driven Development**: All features developed with tests first
- **100% Test Coverage**: Every line of code is tested
- **Refactored Architecture**: Clean, maintainable code structure

### Project Structure

```
os-countdown/
├── docker/                 # Docker configuration
│   ├── docker-compose.yml
│   ├── Dockerfile
│   ├── nginx.conf
│   └── php.ini
├── public/                 # Web root
│   ├── index.php          # Application entry point
│   └── index.html         # Web interface
├── src/                    # Application source code
│   ├── Controllers/       # HTTP request handlers
│   ├── Models/            # Business logic and data models
│   ├── Repositories/      # Data persistence
│   └── routes.php         # Route definitions
├── tests/                  # Test suite
│   ├── Unit/              # Unit tests
│   ├── Integration/       # Integration tests
│   └── Feature/           # Feature tests
├── data/                   # Data storage (JSON files)
├── composer.json           # PHP dependencies
├── phpunit.xml            # PHPUnit configuration
├── Makefile               # Development commands
└── README.md              # This file
```

## 🔧 Available Commands

### Docker Commands
```bash
make build          # Build Docker images
make up             # Start the application
make down           # Stop the application
make restart        # Restart the application
make logs           # Show application logs
make shell          # Open shell in app container
```

### Testing Commands
```bash
make test           # Run all tests with coverage
make test-unit      # Run unit tests only
make test-integration # Run integration tests only
make test-feature   # Run feature tests only
make test-coverage  # Run tests with text coverage
make test-html      # Run tests with HTML coverage report
```

### Development Commands
```bash
make install        # Install dependencies
make dev            # Quick development setup
make prod           # Production-like setup
make status         # Show application status
```

### Maintenance Commands
```bash
make clean          # Clean up generated files
make composer-install    # Install Composer dependencies
make composer-update     # Update Composer dependencies
```

## 🐛 Troubleshooting

### Common Issues

1. **Docker not running**:
   ```bash
   # Start Docker Desktop or Docker daemon
   # Then run: make up
   ```

2. **Port conflicts**:
   ```bash
   # Check if port 80 is in use
   lsof -i :80
   # Modify docker-compose.yml if needed
   ```

3. **Permission issues**:
   ```bash
   # Ensure Docker has proper permissions
   sudo usermod -aG docker $USER
   ```

4. **Test failures**:
   ```bash
   # Clean and rebuild
   make clean
   make build
   make test
   ```

### Getting Help

- Check the logs: `make logs`
- Access container shell: `make shell`
- View application status: `make status`

## 📝 License

This project is for personal use and learning purposes.

## 🤝 Contributing

This is a personal project, but feedback and suggestions are welcome!

## 🎯 Future Enhancements

Potential features for future development:
- Categories/tags for organizing countdowns
- Notifications when countdowns expire
- Export/import functionality
- Dark mode toggle
- Search and filtering capabilities
- Mobile app companion

---

**Built with ❤️ using Test-Driven Development and Clean Code principles**
