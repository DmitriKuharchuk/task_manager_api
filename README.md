# Stack (PHP + Nginx + MySQL)

## Что внутри
- `docker-compose.yml` — только MySQL (порт 3307 на хосте).
- `docker/mysql/init.sql` — скрипт инициализации (необязателен, можно удалить/переименовать).
- **Фабрики и сидеры** для моделей `Task`, `TaskComment`, `TaskNotification` (можно быстро наполнить БД тестовыми данными).

## Быстрый старт
```bash
docker compose up -d --build
```

## Подключение Laravel
В `.env`:
```
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=app
DB_USERNAME=app
DB_PASSWORD=secret
```

> С хоста подключение к БД по `127.0.0.1:3307`. Внутри контейнеров — `mysql:3306`.

## Полезно
- Пересобрать автолоад/кеши Laravel:
```bash
docker compose exec php composer install -o
docker compose exec php php artisan key:generate
docker compose exec php php artisan migrate --seed
docker compose exec php php artisan optimize:clear
```
- Права (если нужно, Linux):
```bash
sudo chown -R $USER:$USER backend
docker compose exec php bash -lc "mkdir -p storage/framework/{cache,data,sessions,testing,views} bootstrap/cache && \
  chmod -R ug+rwX storage bootstrap/cache"
```

## Тестовые данные
- Выполнить сиды:
```bash
docker compose exec php php artisan db:seed
```
- Laravel создаст пользователей, задачи, комментарии и уведомления.
- Можно использовать фабрики напрямую:
```bash
php artisan tinker
>>> \App\Models\Task::factory()->count(10)->create();
```
