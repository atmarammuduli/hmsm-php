# Hospital Management System - Docker Deployment

This document describes how to deploy and test the Hospital Management System using Docker containers.

## Prerequisites

The deployment script will automatically check and install the following if not present:
- Docker
- Docker Compose

## Quick Start

1. **Deploy the application:**
   ```bash
   ./deploy.sh
   ```

2. **Test the deployment:**
   ```bash
   ./test_deployment.sh
   ```

3. **Access the application:**
   - Main Application: http://localhost:8080
   - Login Page: http://localhost:8080/login.php

## Available Commands

### Deployment Script (`deploy.sh`)

```bash
./deploy.sh [OPTION]
```

**Options:**
- `deploy` - Deploy the application (default)
- `start` - Start existing containers
- `stop` - Stop containers
- `restart` - Restart containers
- `logs` - Show application logs
- `status` - Show deployment status
- `cleanup` - Clean up containers and volumes
- `help` - Show help message

**Examples:**
```bash
./deploy.sh                # Deploy the application
./deploy.sh logs           # Show logs
./deploy.sh stop           # Stop containers
./deploy.sh cleanup        # Clean up everything
```

### Test Script (`test_deployment.sh`)

```bash
./test_deployment.sh [OPTION]
```

**Options:**
- `test` - Run comprehensive test (default)
- `http` - Test HTTP endpoints only
- `database` - Test database connection only
- `containers` - Test Docker containers only
- `logs` - Show container logs
- `help` - Show help message

**Examples:**
```bash
./test_deployment.sh                # Run comprehensive test
./test_deployment.sh http           # Test HTTP endpoints
./test_deployment.sh database       # Test database connection
```

## Architecture

The deployment uses two Docker containers:

### 1. MySQL Database Container (`hms_mysql`)
- **Image:** mysql:8.0
- **Port:** 3306
- **Database:** hospital_management
- **Username:** hms_user
- **Password:** hms_password
- **Root Password:** rootpassword

### 2. PHP Application Container (`hms_app`)
- **Image:** Custom PHP 8.1 with Apache
- **Port:** 8080
- **PHP Version:** 8.1
- **Web Server:** Apache
- **Extensions:** PDO MySQL, GD, ZIP, etc.

## Configuration

### Environment Variables

The application uses the following environment variables:
- `DB_HOST` - Database host (default: mysql)
- `DB_NAME` - Database name (default: hospital_management)
- `DB_USER` - Database username (default: hms_user)
- `DB_PASS` - Database password (default: hms_password)

### Database Initialization

The database is automatically initialized with:
- Schema creation from `database/schema.sql`
- Sample data (departments, medicines, admin user)
- System settings

## Default Login Credentials

- **Admin:** admin@hospital.com / admin123
- **Doctor:** doctor@hospital.com / doctor123
- **Patient:** patient@hospital.com / patient123

## Troubleshooting

### Common Issues

1. **Port already in use:**
   ```bash
   # Check what's using the port
   lsof -i :8080
   lsof -i :3306
   
   # Stop the conflicting service or change ports in docker-compose.yml
   ```

2. **Database connection failed:**
   ```bash
   # Check MySQL container logs
   docker logs hms_mysql
   
   # Check if MySQL is ready
   docker exec hms_mysql mysqladmin ping -h localhost
   ```

3. **Application not loading:**
   ```bash
   # Check application container logs
   docker logs hms_app
   
   # Check if Apache is running
   docker exec hms_app ps aux | grep apache
   ```

### Logs

View logs for specific containers:
```bash
# Application logs
docker logs hms_app

# MySQL logs
docker logs hms_mysql

# All logs
docker-compose logs
```

### Container Management

```bash
# View running containers
docker ps

# View all containers
docker ps -a

# Stop all containers
docker-compose down

# Stop and remove volumes
docker-compose down -v

# Rebuild containers
docker-compose build --no-cache
docker-compose up -d
```

## Development

### Making Changes

1. Edit the source code in the project directory
2. Changes are automatically reflected in the container (volume mounted)
3. For PHP configuration changes, restart the container:
   ```bash
   docker-compose restart app
   ```

### Database Changes

1. Modify `database/schema.sql`
2. Recreate the database:
   ```bash
   docker-compose down -v
   docker-compose up -d
   ```

## Security Notes

- This deployment is for **testing purposes only**
- Default passwords should be changed in production
- Database is exposed on localhost:3306 for testing
- Consider using Docker secrets for production deployment

## Cleanup

To completely remove the deployment:
```bash
./deploy.sh cleanup
```

This will:
- Stop all containers
- Remove containers
- Remove volumes
- Clean up Docker system

## Support

For issues related to Docker deployment, check:
1. Container logs: `docker-compose logs`
2. Test script output: `./test_deployment.sh`
3. System resources (memory, disk space)
4. Port availability
