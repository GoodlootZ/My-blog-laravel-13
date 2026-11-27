@extends('layout.main')

@section('title')
Регистрация
@endsection

@section('content')
<p>Регистрация</p>
<form action="register" method="POST">
    @csrf
    <label for="name">Введите имя:</label>
    <input type="text" name="name" required autocomplete="name" value="{{ @old('name') }}">

    <label for="email">Введите почту:</label>
    <input type="email" name="email" required autocomplete="email" value="{{ @old('email') }}">

    <label for="password">Введите пароль:</label>
    <input type="password" name="password" required>

    <label for="password">Повторите пароль:</label>
    <input type="password" name="password_confirmation" required>

    <input type="submit" value="Зарегистрироваться">
</form>

<a href="{{ route('login') }}">Уже есть аккаунт? Войдите!</a>
<a href="{{ route('password.request') }}">Забыли пароль?</a>

@include('include.errors')
@include('include.messages')

@endsection
