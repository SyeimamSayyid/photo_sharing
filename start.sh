#!/bin/bash

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${BLUE}"
echo "╔════════════════════════════════════════════════╗"
echo "║     Photo Sharing - Docker Installation       ║"
echo "╚════════════════════════════════════════════════╝"
echo -e "${NC}"

# Check if Docker is installed
if ! command -v docker &> /dev/null; then
    echo -e "${RED}❌ Docker is not installed!${NC}"
    echo "Please install Docker first: https://www.docker.com/products/docker-desktop"
    exit 1
fi

# Check if Docker Compose is installed
if ! command -v docker-compose &> /dev/null; then
    echo -e "${RED}❌ Docker Compose is not installed!${NC}"
    echo "Please install Docker Compose first"
    exit 1
fi

echo -e "${GREEN}✅ Docker is installed${NC}"
echo -e "${GREEN}✅ Docker Compose is installed${NC}"
echo ""

# Create .env file if not exists
if [ ! -f .env ]; then
    echo -e "${YELLOW}📝 Creating .env file...${NC}"
    cat > .env << EOF
# Database Configuration
MYSQL_ROOT_PASSWORD=root123
MYSQL_DATABASE=photo_sharing
MYSQL_USER=photo_user
MYSQL_PASSWORD=photo_pass123

# Port Configuration
MYSQL_PORT=3306
WEB_PORT=80
PHPMYADMIN_PORT=8080

# Application Configuration
APP_ENV=development
APP_DEBUG=true
EOF
    echo -e "${GREEN}✅ .env file created${NC}"
else
    echo -e "${GREEN}✅ .env file already exists${NC}"
fi

# Create uploads directory
mkdir -p uploads
chmod 777 uploads

echo ""
echo -e "${BLUE}🔨 Building Docker containers...${NC}"
docker-compose build

if [ $? -ne 0 ]; then
    echo -e "${RED}❌ Build failed!${NC}"
    exit 1
fi

echo ""
echo -e "${BLUE}🚀 Starting containers...${NC}"
docker-compose up -d

if [ $? -ne 0 ]; then
    echo -e "${RED}❌ Failed to start containers!${NC}"
    exit 1
fi

echo ""
echo -e "${YELLOW}⏳ Waiting for MySQL to initialize (this may take 15-30 seconds)...${NC}"
sleep 15

# Test MySQL connection
echo -e "${BLUE}🧪 Testing database connection...${NC}"
docker exec photo_sharing_web php -r "\$conn = new mysqli('mysql', 'photo_user', 'photo_pass123', 'photo_sharing'); if (\$conn->connect_error) { echo 'Failed'; exit(1); } echo 'Success'; \$conn->close();" > /dev/null 2>&1

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✅ Database connection successful!${NC}"
else
    echo -e "${YELLOW}⚠️  Database might still be initializing. Please wait a moment and try again.${NC}"
fi

echo ""
echo -e "${GREEN}╔════════════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║          Installation Complete! 🎉            ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════════════╝${NC}"
echo ""
echo -e "${BLUE}📍 Access your application:${NC}"
echo -e "   Website:     ${GREEN}http://localhost${NC}"
echo -e "   phpMyAdmin:  ${GREEN}http://localhost:8080${NC}"
echo ""
echo -e "${BLUE}👤 Default users:${NC}"
echo -e "   Username: ${GREEN}admin${NC} | Password: ${GREEN}password123${NC}"
echo -e "   Username: ${GREEN}user1${NC} | Password: ${GREEN}password123${NC}"
echo -e "   Username: ${GREEN}user2${NC} | Password: ${GREEN}password123${NC}"
echo ""
echo -e "${BLUE}📝 Useful commands:${NC}"
echo -e "   Stop:         ${YELLOW}docker-compose down${NC}"
echo -e "   Restart:      ${YELLOW}docker-compose restart${NC}"
echo -e "   Logs:         ${YELLOW}docker-compose logs -f${NC}"
echo -e "   Status:       ${YELLOW}docker-compose ps${NC}"
echo ""
echo -e "${GREEN}Happy coding! 🚀${NC}"
echo ""