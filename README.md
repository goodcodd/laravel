# Books App - Лавravel Додаток для Книг та Авторів

Цей додаток дозволяє переглядати фейкові дані про книги та авторів.

## Встановлення

### 1. Встановіть залежності
```bash
cd books-app
composer install
```

### 2. Налаштуйте базу даних

Створіть SQLite базу даних:
```bash
touch database/database.sqlite
```

### 3. Створіть міграції та засейте базу даних

```bash
php artisan migrate
php artisan db:seed
```

Це створить:
- Користувача для входу (email: admin@books.com, password: password123)
- 50 авторів з біографіями
- 200+ книг для цих авторів

### 4. Запустіть сервер розробки

```bash
php artisan serve
```

Відкрийте http://localhost:8000 в браузері

## Як увійти в систему

Після запуску сервера відкрийте:
```
http://localhost:8000
```

Ви автоматично перенаправтеся на сторінку входу: `http://localhost:8000/login`

### Дані для входу:
- **Email**: `admin@books.com`
- **Пароль**: `password123`

Після входу ви зможете переглядати всі книги та авторів.

## Функціонал

### Можливості

1. **Список книг** - перегляд усіх книг з пагінацією
2. **Деталі книги** - перегляд параметрів книги
3. **Книги за автором** - всі книги конкретного автора
4. **Список авторів** - перегляд усіх авторів
5. **Деталі автора** - інформація про автора та його книги
6. **Pagination** - перегляд книг з позиції 1 по 30 (і більше)

### API endpoints для отримання списків

- `/books` - всі книги (пагінація)
- `/books?offset=0&limit=30` - книги від позиції 0, 30 штук
- `/authors/{author_id}/books` - всі книги автора
- `/authors` - список авторів

## Структура бази даних

### Таблиця authors
- first_name
- last_name
- nationality
- birth_date
- biography

### Таблиця books
- author_id (зв'язок з authors)
- title
- description
- isbn
- pages
- published_date
- genre
- language

## Моделі

- `Author` - модель автора зі зв'язком hasMany до книг
- `Book` - модель книги зі зв'язком belongsTo до автора
- `User` - модель користувача для автентифікації

## Структура проекту

### Основні папки та файли

```
books-app/
├── app/                    # Основний код додатку
│   ├── Http/
│   │   ├── Controllers/    # Контролери (обробка запитів)
│   │   │   ├── AuthController.php      # Вхід/вихід
│   │   │   ├── BookController.php      # Робота з книгами
│   │   │   └── AuthorController.php    # Робота з авторами
│   │   └── Middleware/     # Middleware для авторизації
│   └── Models/             # Моделі (Author, Book, User)
├── config/                 # Конфігураційні файли
│   ├── app.php             # Основні налаштування
│   ├── database.php        # Налаштування БД
│   └── auth.php            # Налаштування авторизації
├── database/
│   ├── migrations/         # Міграції (схема БД)
│   ├── seeders/            # Seeders (заповнення БД)
│   └── database.sqlite     # SQLite база даних
├── public/                 # Публічні файли
│   └── index.php           # Точка входу
├── resources/
│   └── views/              # Blade templates
│       ├── auth/           # Сторінки входу
│       ├── books/           # Сторінки книг
│       ├── authors/        # Сторінки авторів
│       └── layouts/        # Основний layout
├── routes/
│   └── web.php             # Маршрути
└── artisan                 # CLI Laravel

```

### Опис файлів

**Migrations (database/migrations/):**
- `create_users_table.php` - таблиця користувачів
- `create_authors_table.php` - таблиця авторів
- `create_books_table.php` - таблиця книг
- `create_sessions_table.php` - сесії

**Seeders (database/seeders/):**
- `UserSeeder.php` - створює користувача для входу
- `DatabaseSeeder.php` - заповнює БД авторами та книгами

**Controllers (app/Http/Controllers/):**
- `AuthController.php` - обробка логіну/виходу
- `BookController.php` - показ списку книг та деталей
- `AuthorController.php` - показ списку авторів та деталей

**Views (resources/views/):**
- `home.blade.php` - головна сторінка
- `books/index.blade.php` - список книг
- `books/show.blade.php` - деталі книги
- `authors/index.blade.php` - список авторів
- `authors/show.blade.php` - деталі автора з книгами
- `auth/login.blade.php` - сторінка входу
- `layouts/app.blade.php` - основний шаблон

**Routes (routes/web.php):**
- Визначає які URL відображають які сторінки

### Детальний опис папок та файлів

#### 📁 app/
- **app/Console/** - Artisan команди
- **app/Exceptions/** - Обробка помилок
- **app/Http/** - HTTP обробка
  - **Controllers/** - Контролери (обробка запитів)
  - **Middleware/** - Middleware (авторизація)
  - **Kernel.php** - HTTP Kernel
- **app/Models/** - Моделі (Author, Book, User)
- **app/Providers/** - Service Providers

#### 📁 bootstrap/
- **app.php** - Запуск Laravel додатку
- **cache/** - Кеш файли
- **providers.php** - Реєстрація провайдерів

#### 📁 config/
- **app.php** - Основні налаштування (назва, локалізація)
- **auth.php** - Налаштування авторизації
- **database.php** - Налаштування бази даних
- **cache.php**, **session.php**, **view.php** і т.д.

#### 📁 database/
- **migrations/** - Міграції (створення таблиць)
- **seeders/** - Seeders (заповнення даними)
- **factories/** - Фабрики для створення тестових даних
- **database.sqlite** - SQLite база даних

#### 📁 public/
- **index.php** - Точка входу, всі HTTP запити йдуть сюди

#### 📁 resources/views/
- **auth/** - Сторінки авторизації
- **books/** - Сторінки книг
- **authors/** - Сторінки авторів
- **layouts/** - Основний layout
- **vendor/pagination/** - Кастомна пагінація (без стрілочок)

#### 📁 routes/
- **web.php** - Web маршрути (визначення URL)
- **api.php** - API маршрути

#### 📁 storage/
- **app/** - Файли додатку
- **framework/** - Framework файли
  - **cache/** - Кеш
  - **sessions/** - Сесії користувачів
  - **views/** - Скомпільовані views
  - **testing/** - Файли для тестів
- **logs/** - Логи додатку (laravel.log)

#### 📁 vendor/
- Всі пакети Composer (Laravel, залежності)

#### 📁 Кореневі файли
- **.env** - Змінні середовища (DB налаштування, APP_KEY)
- **artisan** - CLI інструменти Laravel
- **composer.json** - Залежності проекту

### Як це працює

1. Запит → `public/index.php`
2. Маршрутизація → `routes/web.php`
3. Middleware → перевірка авторизації
4. Controller → обробка запиту
5. Model → робота з БД
6. View → відображення результату

