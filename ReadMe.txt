Terminal 1: Elasticsearch
cd C:\dev\moveOnJobArchive\JobArchive
docker compose up -d

Terminal 2: Laravel-serveren
cd C:\dev\moveOnJobArchive\JobArchive
php artisan serve

Terminal 3: Vite/Bootstrap
cd C:\dev\moveOnJobArchive\JobArchive
npm run dev


If fail -
php artisan optimize:clear
php artisan view:clear