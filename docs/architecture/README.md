# Архитектура магазина

## Контекст

Демонстрационный магазин строительных и отделочных материалов. Это модульный монолит Laravel: единый деплой и PostgreSQL, Redis для кэша/очередей, отдельные границы модулей без сетевых вызовов между ними.

## Слои и направление зависимостей

```text
Storefront / Filament / Console
               ↓
          Application
               ↓
             Domain

Infrastructure реализует порты Domain/Application и подключается в composition root.
```

Domain содержит PHP-модели предметной области и контракты репозиториев. Application содержит сценарии и DTO. Infrastructure содержит Eloquent, миграции и адаптеры. Presentation содержит HTTP/Inertia, Filament и Console adapters.

## Bounded contexts

| Контекст | Ответственность | Главный агрегат |
| --- | --- | --- |
| Catalog | Категории, товары, публикация, цены и остатки | Product, Category |
| Cart | Состав корзины и количества | Cart |
| Wishlist | Избранные товары | Wishlist |
| Comparison | Список сравнения | ComparisonList |
| Promotions | Правила и применение промокодов | Promotion |
| Orders | Заказы, позиции и переходы состояний | Order |
| Content | Страницы и настройки магазина | ContentPage |

Межмодульные операции используют application contracts/DTO и доменные события. Запрещены циклические зависимости и прямое изменение Eloquent-сущностей соседнего модуля.

## Ключевые решения

- ADR-0001: модульный монолит с независимыми Domain/Application/Infrastructure/Presentation слоями.
- PostgreSQL — основное хранилище; Redis — кэш, сессии и фоновые очереди.
- Денежные значения хранятся целым числом в минимальных единицах и валютой ISO 4217; `float` запрещен.
- HTTP-списки — query/read models; изменения состояния идут через use cases.
- Сначала реализуется вертикальный срез каталога, затем корзина/избранное/сравнение, акции, заказы, контент и административная панель.

## Ограничения исходной платформы

Исходный репозиторий — Laravel starter kit с Laravel 13, Filament 5, Inertia 3 и Vue 3. Рабочая среда PHP 8.4; ограничение Composer зафиксировано как `^8.4`. Текущая тестовая база проекта — PHPUnit, Pest в исходный шаблон не включен. Текущая Compose конфигурация поднимает PostgreSQL и Redis; приложение/worker пока нужно запускать отдельно, это осталось в инфраструктурном долге.

## Локальный запуск

1. `composer setup`
2. `docker compose up -d postgres redis`
3. Настроить `.env` на PostgreSQL и Redis либо использовать SQLite для быстрой разработки.
4. `php artisan migrate --seed`
5. `npm run dev`

Панель администратора: `/admin` (учетная запись создается сидером, если включен demo seed).
