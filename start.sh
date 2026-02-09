#!/bin/bash

echo "🐳 Starting Forex Exchange with Docker..."
echo ""

# Check if Docker is running
if ! docker info > /dev/null 2>&1; then
    echo "❌ Docker is not running. Please start Docker Desktop first."
    exit 1
fi

echo "✅ Docker is running"

# Copy environment file for Docker
if [ ! -f "backend/.env" ]; then
    cp backend/.env.docker backend/.env
    echo "✅ Environment file configured"
fi

# Start services
echo "🚀 Starting services..."
docker-compose up -d

echo ""
echo "⏳ Waiting for services to start..."
sleep 10

# Check if services are running
echo "📊 Service status:"
docker-compose ps

echo ""
echo "🎉 Setup complete!"
echo ""
echo "📱 Access your application:"
echo "   Frontend: http://localhost:3000"
echo "   Backend:  http://localhost:8000" 
echo "   API:      http://localhost:8000/api/status"
echo ""
echo "👤 Demo accounts:"
echo "   Email: demo@example.com"
echo "   Password: password"
echo ""
echo "🔧 Useful commands:"
echo "   View logs: docker-compose logs -f"
echo "   Stop:      docker-compose down"
echo "   Restart:   docker-compose restart"
echo ""