@extends('layouts.app')

@section('title', $book->title)
@section('content')
<div class="card">
    <a href="{{ route('books.index') }}" class="btn btn-secondary" style="margin-bottom: 20px;">← Назад до списку</a>
    
    <h1>{{ $book->title }}</h1>
    
    <div style="margin: 20px 0;">
        <p><strong>Автор:</strong> <a href="{{ url("/authors/{$book->author_id}") }}">{{ $book->author->full_name }}</a></p>
        <p><strong>ISBN:</strong> {{ $book->isbn }}</p>
        <p><strong>Жанр:</strong> {{ $book->genre }}</p>
        <p><strong>Сторінок:</strong> {{ $book->pages }}</p>
        <p><strong>Дата публікації:</strong> {{ $book->published_date ? $book->published_date->format('d.m.Y') : 'Не вказано' }}</p>
        <p><strong>Мова:</strong> {{ $book->language }}</p>
    </div>
    
    <div style="margin: 20px 0;">
        <h3>Опис:</h3>
        <p>{{ $book->description }}</p>
    </div>
    
    <a href="{{ url("/authors/{$book->author->id}/books") }}" class="btn">Всі книги цього автора</a>
</div>
@endsection

