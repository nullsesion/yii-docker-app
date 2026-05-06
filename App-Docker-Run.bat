@echo off
docker-compose down
TIMEOUT /T 10
docker-compose build
TIMEOUT /T 10
docker-compose up -d
