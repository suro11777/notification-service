## 📌 About Project

Notification Service — микросервис для массовой отправки уведомлений (Email / SMS), построенный на асинхронной архитектуре.

### Основные возможности:

- массовая отправка уведомлений
- приоритизация сообщений (high / normal)
- гарантированная доставка (at-least-once)
- идемпотентность запросов (Idempotency-Key)
- очередь обработки через RabbitMQ
- асинхронная доставка через Laravel Queue Workers
- хранение статусов уведомлений (queued → sent → delivered → failed)
- контроль повторных запросов через Redis

---

## 🐳 Infrastructure

- PostgreSQL → хранение уведомлений
- RabbitMQ → очередь обработки
- Redis → rate limiting
- Laravel Queue Workers → асинхронная обработка

## ⚙️ Tech Stack

- PHP 8.4+
- Laravel 13+
- PostgreSQL
- RabbitMQ
- Redis
- Docker / Docker Compose
- OpenAPI (Swagger)

---

## 🚀 Quick Start

```bash
docker compose up -d --build

docker compose exec app php artisan migrate

docker compose exec app php artisan db:seed

docker compose exec app php artisan config:clear

docker compose exec app php artisan cache:clear
```
---

## 📡 API Documentation (Swagger)

Swagger доступен после запуска проекта:

http://localhost:8000/api/documentation

### 📤 Send Notifications

```http
POST api/notifications
```
#### Idempotency-Key: unique-key
#### Content-Type: application/json
### Body
```json
{
  "channel": "email",
  "priority": "high",
  "message": "Hello user",
  "subscriber_ids": [1, 2, 3]
}
```
## 📥 Get Subscriber Notifications
```http 
GET /subscribers/{id}/notifications
```

## Проверка очереди RabbitMQ

RabbitMQ UI:

http://localhost:15672

Login:
guest / guest

## Tests

```bash
docker compose exec app php artisan test
```
