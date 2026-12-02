# Konferencijos

Konferencijų peržiūros ir administravimo sistema.

## Pirmasis paleidimas

Projekto aplanke vykdyti:

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm ci
npm run build
php artisan serve
```

Atidaryti http://127.0.0.1:8000.

## Administratorius

El. paštas: admin@example.com  
Slaptažodis: Admin12345!
