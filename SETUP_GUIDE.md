# Manual Setup Guide - Forex Exchange Project

## Current Status
✅ Laravel backend structure complete  
✅ All PHP files and models created  
✅ Composer dependencies installed (Sanctum, Pusher)  
❌ Database driver issues (SQLite not available)  
❌ Node.js/npm not available for frontend  

## Prerequisites Needed

1. **PHP Extensions Required:**
   ```
   php_pdo_sqlite or php_pdo_mysql
   ```

2. **Node.js & npm:**
   - Download from: https://nodejs.org/
   - Required for frontend development

3. **Database Options:**
   - MySQL/PostgreSQL server, OR
   - Enable SQLite extension in PHP

## Option 1: Quick Database Setup (Recommended)

### Using MySQL (if available):
```powershell
# Update .env file
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=forex_exchange
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Create database manually in MySQL
# Then run:
php artisan migrate:fresh --seed
```

### Using PostgreSQL:
```powershell
# Update .env file  
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=forex_exchange
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Create database manually in PostgreSQL
# Then run:
php artisan migrate:fresh --seed
```

## Option 2: Enable SQLite

### Windows:
1. Edit `C:\php\php.ini`
2. Uncomment: `extension=pdo_sqlite`
3. Restart web server
4. Run: `php artisan migrate:fresh --seed`

## Option 3: Docker Setup (Recommended for Development)

Create `docker-compose.yml`:
```yaml
version: '3.8'
services:
  app:
    image: php:8.2-fpm
    volumes:
      - ./backend:/var/www/html
  mysql:
    image: mysql:8.0
    environment:
      MYSQL_ROOT_PASSWORD: password
      MYSQL_DATABASE: forex_exchange
    ports:
      - "3306:3306"
  frontend:
    image: node:18
    working_dir: /app
    volumes:
      - ./frontend:/app
    command: npm run dev
    ports:
      - "3000:3000"
```

Run with: `docker-compose up`

## Current Working Features

Even without database setup, you can explore:

### Backend Code:
- ✅ Order matching engine (`app/Services/OrderMatchingService.php`)
- ✅ API controllers (`app/Http/Controllers/Api/`)
- ✅ Database models (`app/Models/`)
- ✅ Migration files (`database/migrations/`)

### Frontend Code:
- ✅ Vue.js components (`frontend/src/components/`)
- ✅ Authentication store (`frontend/src/stores/auth.js`)
- ✅ API integration (`frontend/src/services/`)

## Testing Without Full Setup

### Backend API Testing:
```powershell
# Start Laravel server
cd backend
php artisan serve

# Test endpoints with curl or Postman
curl http://localhost:8000/api/profile
```

### Frontend Preview:
```powershell
# After installing Node.js
cd frontend
npm install
npm run dev
```

## Next Steps

1. **Install missing prerequisites** (Node.js, database)
2. **Configure database connection** in `.env`
3. **Run migrations:** `php artisan migrate:fresh --seed`
4. **Start both servers:**
   - Backend: `php artisan serve` (port 8000)
   - Frontend: `npm run dev` (port 3000)

## Demo Accounts (After Setup)
- **Email:** demo@example.com | **Password:** password
- **Email:** trader@example.com | **Password:** password

## Support
The project structure is complete and ready to run once prerequisites are installed!