@extends('layouts.app')

@section('title', 'Книги автора')
@section('content')
<div class="card">
    <a href="{{ url("/authors/{$author->id}") }}" class="btn btn-secondary" style="margin-bottom: 20px;">← Назад до автора</a>
    
    <h1>Книги автора: {{ $author->full_name }}</h1>
    
    <div style="margin: 20px 0;">
        <a href="{{ url("/authors/{$author->id}") }}" class="btn btn-secondary">Переглянути автора</a>
    </div>
    
    <div class="book-list" style="margin-top: 20px;">
        @forelse($author->books as $book)
            <div class="book-item">
                <h3><a href="{{ route('books.show', $book->id) }}">{{ $book->title }}</a></h3>
                <div style="margin-top: 10px;">
                    <small>ISBN: {{ $book->isbn }}</small><br>
                    <small>Жанр: {{ $book->genre }}</small><br>
                    <small>Сторінок: {{ $book->pages }}</small><br>
                    <small>Дата публікації: {{ $book->published_date ? $book->published_date->format('d.m.Y') : 'Не вказано' }}</small>
                </div>
            </div>
        @empty
            <p>У цього автора поки немає книг</p>
        @endforelse
    </div>
</div>
@endsection

