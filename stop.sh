#!/bin/bash

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${BLUE}"
echo "╔════════════════════════════════════════════════╗"
echo "║       Photo Sharing - Stopping Services       ║"
echo "╚════════════════════════════════════════════════╝"
echo -e "${NC}"
echo ""

echo -e "${YELLOW}What do you want to do?${NC}"
echo "1) Stop containers (keep data)"
echo "2) Stop and remove containers (keep data)"
echo "3) Remove everything including data (⚠️ DANGEROUS)"
echo ""
read -p "Enter choice [1-3]: " choice

case $choice in
    1)
        echo ""
        echo -e "${BLUE}⏸️  Stopping containers...${NC}"
        docker-compose stop
        echo -e "${GREEN}✅ Containers stopped${NC}"
        echo -e "${YELLOW}To start again: docker-compose start${NC}"
        ;;
    2)
        echo ""
        echo -e "${BLUE}🛑 Stopping and removing containers...${NC}"
        docker-compose down
        echo -e "${GREEN}✅ Containers stopped and removed${NC}"
        echo -e "${YELLOW}To start again: docker-compose up -d${NC}"
        echo -e "${GREEN}💾 Your data is safe in Docker volumes${NC}"
        ;;
    3)
        echo ""
        echo -e "${RED}⚠️  WARNING: This will delete ALL data!${NC}"
        read -p "Are you absolutely sure? Type 'yes' to confirm: " confirm
        if [ "$confirm" = "yes" ]; then
            echo ""
            echo -e "${RED}🗑️  Removing everything...${NC}"
            docker-compose down -v
            rm -rf uploads/*
            echo -e "${GREEN}✅ All containers and data removed${NC}"
        else
            echo -e "${YELLOW}❌ Cancelled${NC}"
        fi
        ;;
    *)
        echo -e "${RED}Invalid choice${NC}"
        exit 1
        ;;
esac

echo ""