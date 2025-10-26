@extends('layouts.app')

@section('title', 'Вхід')
@section('content')
<div class="card" style="max-width: 400px; margin: 50px auto;">
    <h1>Вхід в систему</h1>
    
    <form action="{{ route('login') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
            @if($errors->has('email'))
                <div class="error">{{ $errors->first('email') }}</div>
            @endif
        </div>
        
        <div class="form-group">
            <label for="password">Пароль</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <button type="submit" class="btn">Увійти</button>
    </form>
</div>
@endsection

