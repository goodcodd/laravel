@extends('layouts.app')

@section('title', 'Головна')
@section('content')
<div class="card">
    <h1>Вітаємо в Бібліотеці!</h1>
    
    <div style="margin: 40px 0;">
        <h2 style="color: #2c3e50; text-align: center; margin-bottom: 30px;">📚 У нашій бібліотеці</h2>
        <div style="display: flex; justify-content: center; gap: 50px; flex-wrap: wrap;">
            <div style="text-align: center; padding: 30px; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); min-width: 200px;">
                <div style="font-size: 64px; font-weight: bold; color: #3498db; margin: 20px 0;">{{ \App\Models\Book::count() }}</div>
                <p style="font-size: 20px; color: #555; font-weight: 500;">Книг</p>
            </div>
            
            <div style="text-align: center; padding: 30px; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); min-width: 200px;">
                <div style="font-size: 64px; font-weight: bold; color: #27ae60; margin: 20px 0;">{{ \App\Models\Author::count() }}</div>
                <p style="font-size: 20px; color: #555; font-weight: 500;">Авторів</p>
            </div>
        </div>
    </div>
    
    <div style="margin: 40px 0; padding: 20px; background: #f9f9f9; border-radius: 8px;">
        <h3 style="text-align: center; margin-bottom: 20px;">Вибірка книг</h3>
        <form method="GET" action="{{ route('books.index') }}" style="display: flex; gap: 15px; justify-content: center; align-items: end; flex-wrap: wrap;">
            <div class="form-group" style="margin: 0;">
                <label style="display: block; margin-bottom: 5px; text-align: left;">Почати з позиції:</label>
                <input type="number" name="offset" value="0" min="0" style="width: 100px; padding: 8px;" />
            </div>
            <div class="form-group" style="margin: 0;">
                <label style="display: block; margin-bottom: 5px; text-align: left;">Кількість книг:</label>
                <input type="number" name="limit" value="30" min="1" max="100" style="width: 100px; padding: 8px;" />
            </div>
            <div style="margin: 0;">
                <button type="submit" class="btn">Показати книги</button>
            </div>
        </form>
        <p style="margin-top: 15px; text-align: center; color: #666; font-size: 14px;">
            Приклад: Почати з позиції 1, Кількість книг 30 - покаже книги з 1 по 30
        </p>
    </div>
    
    <div style="margin: 40px 0; text-align: center;">
        <a href="{{ route('books.index') }}" class="btn" style="margin: 10px; padding: 15px 40px; font-size: 18px;">Переглянути всі книги</a>
        <a href="{{ route('authors.index') }}" class="btn btn-secondary" style="margin: 10px; padding: 15px 40px; font-size: 18px;">Переглянути авторів</a>
    </div>
    
    <div style="margin: 40px 0; padding: 20px; background: #f9f9f9; border-radius: 8px;">
        <h3>Як користуватись:</h3>
        <ul style="line-height: 2; color: #555;">
            <li>📖 <strong>Книги</strong> - перегляньте всі доступні книги в бібліотеці</li>
            <li>👤 <strong>Автори</strong> - дізнайтеся більше про авторів та їхні книги</li>
            <li>📚 <strong>Навігація</strong> - використовуйте меню вище для перегляду розділів</li>
        </ul>
    </div>
</div>
@endsection

