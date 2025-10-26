@extends('layouts.app')

@section('title', 'Список авторів')
@section('content')
<div class="card">
    <h1>Список авторів</h1>
    
    <div class="book-list">
        @forelse($authors as $author)
            <div class="book-item">
                <h3><a href="{{ route('authors.show', $author->id) }}">{{ $author->full_name }}</a></h3>
                <div style="margin-top: 10px;">
                    <p><strong>Національність:</strong> {{ $author->nationality ?? 'Не вказано' }}</p>
                    <p><strong>Дата народження:</strong> {{ $author->birth_date ? $author->birth_date->format('d.m.Y') : 'Не вказано' }}</p>
                    <p><strong>Кількість книг:</strong> {{ $author->books->count() }}</p>
                </div>
            </div>
        @empty
            <p>Авторів не знайдено</p>
        @endforelse
    </div>
    
    @if(method_exists($authors, 'links'))
        <div class="pagination">
            {{ $authors->links() }}
        </div>
    @endif
</div>
@endsection

