# Встановлення та Налаштування

## Швидке Встановлення

### Варіант 1: Використання вбудованого скрипта
```bash
cd books-app
./setup.sh
```

### Варіант 2: Ручне встановлення

1. **Встановіть залежності**:
```bash
cd books-app
composer install
```

2. **Створіть базу даних SQLite**:
```bash
touch database/database.sqlite
```

3. **Запустіть міграції**:
```bash
php artisan migrate --force
```

4. **Заповніть базу даних тестовими даними**:
```bash
php artisan db:seed --force
```

## Запуск

```bash
php artisan serve
```

Потім відкрийте в браузері: http://localhost:8000

## Вхід в систему

- **Email**: `admin@books.com`
- **Пароль**: `password123`

## Функціонал

### Основний функціонал
- ✅ Авторизація (логін/вихід)
- ✅ Список усіх книг з пагінацією
- ✅ Перегляд деталей книги
- ✅ Список усіх авторів
- ✅ Перегляд авторів та їхніх книг
- ✅ Книги за автором
- ✅ Offset та limit для вибірки (наприклад, книги з 1 по 30)

### URL-адреси

- `/` або `/books` - список книг
- `/books/{id}` - деталі книги
- `/authors` - список авторів
- `/authors/{id}` - деталі автора
- `/authors/{id}/books` - всі книги автора

### Приклади використання

**Отримати книги з позиції 1 по 30:**
```
http://localhost:8000/books?offset=0&limit=30
```

**Отримати книги автора:**
```
http://localhost:8000/authors/1/books
```

## Структура проекту

```
books-app/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── BookController.php
│   │   │   └── AuthorController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── User.php
│   │   ├── Author.php
│   │   └── Book.php
│   └── ...
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── UserSeeder.php
├── resources/
│   └── views/
│       ├── auth/
│       ├── books/
│       └── authors/
├── routes/
│   └── web.php
└── README.md
```

## База даних

**Автоматично створюється:**
- 1 користувач (admin)
- 50 авторів
- 200+ книг

Всі дані генеруються випадковим чином з українським контентом.

