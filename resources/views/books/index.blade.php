@extends('layouts.app')

@section('title', 'Список книг')
@section('content')
<div class="card">
    <h1>Список книг</h1>
    
    @if(isset($books) && $books->count() > 0)
        <p style="margin-bottom: 20px; color: #666;">Всього книг: {{ method_exists($books, 'total') ? $books->total() : $books->count() }}</p>
        
        <div class="book-list">
            @foreach($books as $book)
                <div class="book-item">
                    <h3><a href="{{ route('books.show', $book->id) }}">{{ $book->title }}</a></h3>
                    <div class="author-info">
                        Автор: <a href="{{ url("/authors/{$book->author_id}") }}">{{ $book->author->full_name ?? 'Не вказано' }}</a>
                    </div>
                    <div style="margin-top: 10px;">
                        <small>ISBN: {{ $book->isbn }}</small><br>
                        <small>Жанр: {{ $book->genre }}</small><br>
                        <small>Сторінок: {{ $book->pages }}</small>
                    </div>
                </div>
            @endforeach
        </div>
        
        @if(method_exists($books, 'links'))
            <div class="pagination">
                {{ $books->links() }}
            </div>
        @endif
    @else
        <p>Книг не знайдено</p>
    @endif
</div>
@endsection

