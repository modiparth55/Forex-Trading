# Forex Exchange - Docker Setup

## 🐳 Docker Quick Start

### Prerequisites
- Docker Desktop installed
- Docker Compose available

### 🚀 One-Command Setup
```bash
docker-compose up -d
```

This will start:
- **MySQL Database** (port 3306)
- **Laravel Backend** (port 8000) 
- **Vue.js Frontend** (port 3000)
- **Redis Cache** (port 6379)

### 📱 Access the Application
- **Frontend**: http://localhost:3000
- **Backend API**: http://localhost:8000
- **API Status**: http://localhost:8000/api/status

### 👤 Demo Accounts
- **Email**: demo@example.com | **Password**: password
- **Email**: trader@example.com | **Password**: password

## 🛠️ Development Commands

### View Logs
```bash
# All services
docker-compose logs -f

# Specific service
docker-compose logs -f backend
docker-compose logs -f frontend
```

### Execute Commands in Containers
```bash
# Laravel commands
docker-compose exec backend php artisan migrate
docker-compose exec backend php artisan tinker

# Frontend commands  
docker-compose exec frontend npm run build
docker-compose exec frontend npm install new-package
```

### Stop Services
```bash
docker-compose down
```

### Restart Services
```bash
docker-compose restart
```

### Full Reset (including database)
```bash
docker-compose down -v
docker-compose up -d
```

## 🔧 Configuration

### Database Access
- **Host**: localhost:3306
- **Database**: forex_exchange
- **Username**: forge
- **Password**: password

### Environment Variables
- Backend: `.env.docker` (automatically used)
- Frontend: `frontend/.env`

### Pusher Configuration
Update in `.env.docker`:
```env
PUSHER_APP_ID=your_app_id
PUSHER_APP_KEY=your_app_key
PUSHER_APP_SECRET=your_app_secret
```

## 🐛 Troubleshooting

### Container Issues
```bash
# Rebuild containers
docker-compose build --no-cache

# Check container status
docker-compose ps

# View specific container logs
docker-compose logs backend
```

### Database Connection Issues
```bash
# Restart MySQL
docker-compose restart mysql

# Check if database is ready
docker-compose exec backend nc -z mysql 3306
```

### Permission Issues
```bash
# Fix Laravel permissions
docker-compose exec backend chown -R www-data:www-data storage bootstrap/cache
```

## 📊 Features Available

### ✅ Working Features:
- User registration/login
- Order placement (buy/sell)
- Real-time order matching
- Balance management
- Order history
- Live orderbook

### 🔄 Real-time Features:
- Order matching notifications
- Balance updates
- Orderbook changes

## 🔒 Security Notes

- Default passwords are for development only
- Update credentials for production use
- Pusher keys need to be configured for real-time features

## 📈 Scaling Options

### Production Deployment:
```bash
# Use production configuration
docker-compose -f docker-compose.yml -f docker-compose.prod.yml up -d
```

### Load Balancing:
- Add nginx reverse proxy
- Scale backend containers
- Use external database

The Docker setup eliminates all dependency issues and provides a consistent development environment!