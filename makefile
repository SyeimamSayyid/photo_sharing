.PHONY: help install up down restart logs build clean backup restore shell-web shell-db ps stop start

help: ## Tampilkan bantuan
	@echo "╔════════════════════════════════════════════════╗"
	@echo "║     Photo Sharing - Docker Commands            ║"
	@echo "╚════════════════════════════════════════════════╝"
	@echo ""
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-15s\033[0m %s\n", $$1, $$2}'
	@echo ""

install: ## Install dan jalankan pertama kali
	@echo "🚀 Starting installation..."
	@cp -n .env.example .env 2>/dev/null || true
	@echo "📦 Building containers..."
	@docker-compose build
	@echo "🔄 Starting containers..."
	@docker-compose up -d
	@echo "⏳ Waiting for MySQL to be ready..."
	@sleep 15
	@echo ""
	@echo "✅ Installation complete!"
	@echo ""
	@echo "📍 Access your application:"
	@echo "   Website:     http://localhost"
	@echo "   phpMyAdmin:  http://localhost:8080"
	@echo ""
	@echo "👤 Default users:"
	@echo "   Username: admin | Password: password123"
	@echo "   Username: user1 | Password: password123"
	@echo "   Username: user2 | Password: password123"

up: ## Jalankan semua container
	@docker-compose up -d
	@echo "⏳ Waiting for services to start..."
	@sleep 5
	@echo "✅ All services started!"
	@echo "   Website:     http://localhost"
	@echo "   phpMyAdmin:  http://localhost:8080"

down: ## Stop dan hapus container
	@docker-compose down
	@echo "✅ All containers stopped and removed"

stop: ## Stop container (tanpa hapus)
	@docker-compose stop
	@echo "✅ All containers stopped"

start: ## Start container yang sudah ada
	@docker-compose start
	@echo "✅ All containers started"

restart: ## Restart semua container
	@docker-compose restart
	@echo "✅ All containers restarted"

logs: ## Lihat logs semua container
	@docker-compose logs -f

logs-web: ## Lihat logs web server
	@docker-compose logs -f web

logs-db: ## Lihat logs database
	@docker-compose logs -f mysql

build: ## Build ulang container
	@docker-compose build --no-cache
	@docker-compose up -d
	@echo "✅ Containers rebuilt and started"

clean: ## Hapus semua (termasuk volume/data)
	@echo "⚠️  WARNING: This will delete all data!"
	@read -p "Are you sure? [y/N] " -n 1 -r; \
	echo; \
	if [[ $$REPLY =~ ^[Yy]$$ ]]; then \
		docker-compose down -v; \
		rm -rf uploads/*; \
		echo "✅ All data has been deleted!"; \
	else \
		echo "❌ Cancelled"; \
	fi

ps: ## Lihat status container
	@docker-compose ps

backup: ## Backup database
	@mkdir -p backups
	@echo "💾 Creating backup..."
	@docker exec photo_sharing_mysql mysqldump -uphoto_user -pphoto_pass123 photo_sharing > backups/backup_$(shell date +%Y%m%d_%H%M%S).sql
	@echo "✅ Database backed up to backups/"
	@ls -lh backups/ | tail -1

restore: ## Restore database (usage: make restore FILE=backup.sql)
	@if [ -z "$(FILE)" ]; then \
		echo "❌ Error: FILE parameter required"; \
		echo "Usage: make restore FILE=backups/backup_XXXXXXXX_XXXXXX.sql"; \
		exit 1; \
	fi
	@echo "📥 Restoring database from $(FILE)..."
	@docker exec -i photo_sharing_mysql mysql -uphoto_user -pphoto_pass123 photo_sharing < $(FILE)
	@echo "✅ Database restored successfully!"

shell-web: ## Masuk ke container web
	@docker exec -it photo_sharing_web bash

shell-db: ## Masuk ke MySQL CLI
	@docker exec -it photo_sharing_mysql mysql -uphoto_user -pphoto_pass123 photo_sharing

fix-permissions: ## Fix permission folder uploads
	@echo "🔧 Fixing permissions..."
	@docker exec photo_sharing_web chown -R www-data:www-data /var/www/html/uploads
	@docker exec photo_sharing_web chmod -R 777 /var/www/html/uploads
	@echo "✅ Permissions fixed!"

stats: ## Lihat resource usage
	@docker stats --no-stream

test: ## Test koneksi database
	@echo "🧪 Testing database connection..."
	@docker exec photo_sharing_web php -r "$$conn = new mysqli('mysql', 'photo_user', 'photo_pass123', 'photo_sharing'); if ($$conn->connect_error) { echo '❌ Connection failed: ' . $$conn->connect_error . PHP_EOL; exit(1); } echo '✅ Database connection successful!' . PHP_EOL; $$conn->close();"

update: ## Update dan restart containers
	@echo "🔄 Updating containers..."
	@docker-compose pull
	@docker-compose up -d --build
	@echo "✅ Containers updated!"

prune: ## Bersihkan Docker (unused images/containers)
	@echo "🧹 Cleaning unused Docker resources..."
	@docker system prune -f
	@echo "✅ Cleanup complete!"