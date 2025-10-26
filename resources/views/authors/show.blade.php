@extends('layouts.app')

@section('title', $author->full_name)
@section('content')
<div class="card">
    <a href="{{ route('authors.index') }}" class="btn btn-secondary" style="margin-bottom: 20px;">← Назад до списку</a>
    
    <h1>{{ $author->full_name }}</h1>
    
    <div style="margin: 20px 0;">
        <p><strong>Національність:</strong> {{ $author->nationality ?? 'Не вказано' }}</p>
        <p><strong>Дата народження:</strong> {{ $author->birth_date ? $author->birth_date->format('d.m.Y') : 'Не вказано' }}</p>
        <p><strong>Кількість книг:</strong> {{ $author->books->count() }}</p>
    </div>
    
    <div style="margin: 20px 0;">
        <h3>Біографія:</h3>
        <p>{{ $author->biography ?? 'Біографія не вказана' }}</p>
    </div>
    
    <div style="margin: 30px 0;">
        <h2>Книги автора ({{ $author->books->count() }})</h2>
    </div>
    
    @if($author->books->count() > 0)
        <div class="book-list" style="margin-top: 20px;">
            @foreach($author->books as $book)
                <div class="book-item">
                    <h3><a href="{{ route('books.show', $book->id) }}">{{ $book->title }}</a></h3>
                    <div style="margin-top: 10px;">
                        <small>ISBN: {{ $book->isbn }}</small><br>
                        <small>Жанр: {{ $book->genre }}</small><br>
                        <small>Сторінок: {{ $book->pages }}</small><br>
                        <small>Дата публікації: {{ $book->published_date ? $book->published_date->format('d.m.Y') : 'Не вказано' }}</small>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p>У цього автора поки немає книг</p>
    @endif
</div>
@endsection

