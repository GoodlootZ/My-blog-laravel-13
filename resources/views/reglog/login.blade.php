@extends('layout.main')

@section('title')
Вход
@endsection

@section('content')
<p>Вход</p>
<form action="login" method="POST">
    @csrf
    <label for="email">Введите почту:</label>
    <input type="email" name="email" required autocomplete="email" value="{{ @old('email') }}">

    <label for="password">Введите пароль:</label>
    <input type="password" name="password" required>

    <label for="remember_me">Запомнить меня? </label>
    <input type="checkbox" name="remember_me" value="1">

    <input type="submit" value="Войти">
</form>

<a href="{{ route('register') }}">Ещё нет аккаута? Создайте!</a>
<a href="{{ route('password.request') }}">Забыли пароль?</a>

@include('include.errors')
@include('include.messages')

@endsection
