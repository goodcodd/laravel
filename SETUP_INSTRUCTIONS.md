# Інструкції з Встановлення

## PHP не знайдено на системі

Для роботи Laravel потрібен PHP 8.1 або новіший.

## Варіант 1: Встановлення через Homebrew (Рекомендовано для macOS)

```bash
# Перевірте, чи встановлений Homebrew
brew --version

# Якщо Homebrew не встановлений, встановіть його:
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# Встановіть PHP
brew install php

# Перевірте встановлення
php --version
```

## Варіант 2: Скачати з офіційного сайту

1. Відвідайте https://www.php.net/downloads.php
2. Завантажте PHP 8.1 або новіший для macOS
3. Встановіть пакет

## Варіант 3: Використати Docker

```bash
# Якщо у вас встановлений Docker
docker run -it -v "$(pwd)":/app -w /app php:8.2 php artisan migrate
```

## Після встановлення PHP

```bash
cd /Users/anastasiia/laravel/books-app

# Встановіть залежності Laravel
composer install

# Створіть базу даних
touch database/database.sqlite

# Запустіть міграції
php artisan migrate

# Заповніть базу даних тестовими даними
php artisan db:seed

# Запустіть сервер
php artisan serve
```

## Вхід в систему

- **URL**: http://localhost:8000
- **Email**: admin@books.com
- **Пароль**: password123

## Альтернатива: Використати Laravel Herd

Laravel Herd - це простий спосіб запуску Laravel на macOS:

```bash
# Встановіть Herd
brew install laravel-herd

# Herd автоматично встановить PHP та налаштує середовище
```

