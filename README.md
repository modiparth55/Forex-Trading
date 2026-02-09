# Forex Exchange Mini Engine

A limit-order exchange system built with Laravel backend and Vue.js frontend, featuring real-time order matching and live updates via Pusher.

## Features

- **Backend (Laravel)**
  - User authentication with Laravel Sanctum
  - Limit order creation and cancellation
  - Atomic order matching engine with 1.5% commission
  - Real-time broadcasting via Pusher
  - Balance and asset management with race condition protection

- **Frontend (Vue.js with Composition API)**
  - Responsive UI with Tailwind CSS
  - Order form with buy/sell functionality
  - Live orderbook display
  - Wallet overview with USD and asset balances
  - User orders management with filtering
  - Real-time updates without page refresh

## Technology Stack

- **Backend**: Laravel 11, MySQL/PostgreSQL, Laravel Sanctum, Pusher
- **Frontend**: Vue.js 3, Vue Router, Axios, Laravel Echo, Tailwind CSS
- **Real-time**: Pusher via Laravel Broadcasting

## Database Schema

### Tables
- `users` - User accounts with USD balance
- `assets` - User crypto assets (BTC, ETH) with locked amounts
- `orders` - Limit orders with status tracking
- `trades` - Executed trade records with commission tracking

## Quick Setup (Recommended)

1. **Run the automated setup script:**
   ```bash
   # For Windows PowerShell (Recommended)
   .\setup.ps1
   
   # Or for Command Prompt
   setup.bat
   ```

2. **Start the servers:**
   ```bash
   # Terminal 1 - Backend
   cd backend
   php artisan serve
   
   # Terminal 2 - Frontend  
   cd frontend
   npm run dev
   ```

3. **Access the application:**
   - Frontend: http://localhost:3000
   - Backend API: http://localhost:8000

4. **Login with demo account:**
   - Email: `demo@example.com`
   - Password: `password`

## Manual Setup (Alternative)

If the automated setup fails, follow these manual steps:

### Prerequisites
- PHP 8.2+
- Composer
- Node.js 18+
- MySQL or PostgreSQL
- Pusher account (for real-time features)

### Backend Setup

1. Navigate to backend directory:
   ```bash
   cd backend
   ```

2. Install dependencies:
   ```bash
   composer install
   ```

3. Configure environment:
   ```bash
   cp .env.example .env
   ```

4. Update `.env` file with your database and Pusher credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=forex_exchange
   DB_USERNAME=root
   DB_PASSWORD=your_password

   BROADCAST_CONNECTION=pusher
   PUSHER_APP_ID=your_app_id
   PUSHER_APP_KEY=your_app_key
   PUSHER_APP_SECRET=your_app_secret
   PUSHER_APP_CLUSTER=mt1
   ```

5. Generate application key:
   ```bash
   php artisan key:generate
   ```

6. Run migrations and seed data:
   ```bash
   php artisan migrate --seed
   ```

7. Start the Laravel server:
   ```bash
   php artisan serve
   ```

### Frontend Setup

1. Navigate to frontend directory:
   ```bash
   cd frontend
   ```

2. Install dependencies:
   ```bash
   npm install
   ```

3. Create `.env` file:
   ```env
   VITE_PUSHER_APP_KEY=your_app_key
   VITE_PUSHER_APP_CLUSTER=mt1
   ```

4. Start the development server:
   ```bash
   npm run dev
   ```

## API Endpoints

### Authentication
- `POST /api/register` - Register new user
- `POST /api/login` - Login user
- `POST /api/logout` - Logout user

### Trading
- `GET /api/profile` - Get user profile with balances
- `GET /api/orders?symbol=BTC` - Get orderbook for symbol
- `POST /api/orders` - Create limit order
- `POST /api/orders/{id}/cancel` - Cancel order
- `GET /api/my-orders` - Get user's orders

## Default Users

The seeder creates two demo accounts:

1. **Demo User**
   - Email: `demo@example.com`
   - Password: `password`
   - Starting balance: $10,000 USD + 1 BTC + 10 ETH

2. **Test Trader**
   - Email: `trader@example.com`
   - Password: `password`
   - Starting balance: $15,000 USD + 0.5 BTC

## Order Matching Logic

### Buy Orders
- Check USD balance ≥ (price × amount)
- Lock USD funds
- Match with sell orders where sell_price ≤ buy_price

### Sell Orders
- Check available asset amount ≥ order amount
- Lock crypto assets
- Match with buy orders where buy_price ≥ sell_price

### Commission
- 1.5% of trade value
- Deducted from seller's proceeds
- Example: 0.01 BTC @ $95,000 = $950 volume, $14.25 commission

## Real-time Features

- Order matching broadcasts to both parties via private channels
- Live balance updates
- Real-time orderbook changes
- Instant order status updates

## Security Features

- JWT token authentication
- Database transactions for atomic operations
- Input validation and sanitization
- Protected API routes
- Race condition prevention with DB locks

## File Structure

```
backend/
├── app/
│   ├── Http/Controllers/Api/
│   ├── Models/
│   ├── Services/
│   └── Events/
├── database/
│   ├── migrations/
│   └── seeders/
└── routes/

frontend/
├── src/
│   ├── components/
│   ├── views/
│   ├── stores/
│   └── services/
└── public/
```

## Development Notes

- The system supports full order matching only (no partial fills in this implementation)
- Commission is calculated and deducted on each trade
- Real-time updates require a valid Pusher configuration
- All monetary calculations use bcmath for precision
- Frontend uses Composition API for reactive state management

## Testing

Use the demo accounts to test the complete trading flow:
1. Login with different users in separate browser tabs
2. Place opposite orders (one buy, one sell)
3. Watch real-time matching and balance updates
4. Test order cancellation functionality

## License

This project is for educational/demonstration purposes.