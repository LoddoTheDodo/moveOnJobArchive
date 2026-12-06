Terminal 1: Elasticsearch
<<<<<<< HEAD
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
=======
cd JobArchive
docker compose up -d

Terminal 2: Laravel-serveren
cd JobArchive
php artisan serve

Terminal 3: Vite/Bootstrap
cd JobArchive
npm run dev

Tilføj data i ElasticSearch
Opret index:
php artisan app:create-archived-job-index
Tilføj data:
php artisan app:index-archived-jobs
>>>>>>> 63186e64d3f85804270fe97d0d56151a72996330
