# Крепко

Интернет-магазин строительных материалов. Витрина работает на Laravel, Inertia и Vue, панель управления — на Filament.

## Требования

- PHP 8.4 или 8.5, Composer 2 и расширения PHP для PostgreSQL, Redis и Intl.
- Node.js 22.18+ из ветки 22 LTS или Node.js 24.11+ из ветки 24 LTS и npm для сборки витрины.
- PostgreSQL, Redis и FrankenPHP для запуска через Laravel Octane.

## Развёртывание

1. При первой установке скопируйте [`.env.example`](.env.example) в `.env`. Задайте `APP_ENV=production`, `APP_DEBUG=false`, внешний адрес в `APP_URL` и параметры подключения `DB_*` и `REDIS_*`. Значения для подключения и `APP_KEY` храните в окружении развёртывания или в закрытом `.env`.
2. Установите зависимости и соберите витрину.

   ```bash
   composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
   npm ci --include=dev
   npm run build
   ```

3. Если при первой установке `APP_KEY` ещё не задан, выполните `php artisan key:generate --force`. При последующих развёртываниях используйте тот же ключ. Убедитесь, что пользователь приложения может писать в `storage` и `bootstrap/cache`.
4. Примените миграции и обновите кеш приложения.

   ```bash
   php artisan migrate --force
   php artisan optimize
   ```

## Администратор

Передайте `SUPER_ADMIN_EMAIL` и `SUPER_ADMIN_PASSWORD` в окружение процесса Artisan и после миграций выполните:

```bash
php artisan db:seed --class=SuperAdminSeeder --force
```

Для входа откройте `/admin/login`. Повторный запуск с тем же email применяет новый пароль, если он изменился. Если email уже занят покупателем, команда завершится ошибкой.

## Запуск

Запустите веб-приложение и обработчик очереди как отдельные процессы под управлением менеджера служб.

```bash
php artisan octane:start --server=frankenphp --host=127.0.0.1 --port=8002
php artisan queue:work redis
```

Настройте прокси с HTTPS на внешний адрес приложения и направьте запросы на порт Octane. Витрина открывается по пути `/`, панель управления — по `/admin`. После обновления кода и конфигурации перезапустите оба процесса.

## Docker

```bash
docker build -t shop-filament .
```

Dockerfile устанавливает PHP-зависимости и собирает витрину внутри сборки. Готовый образ запускает FrankenPHP на порту 80. Для миграций, создания администратора и запуска воркера можно использовать тот же образ, передав нужную команду и переменные окружения при запуске. Для PostgreSQL и Redis используйте адреса, доступные из контейнера.
