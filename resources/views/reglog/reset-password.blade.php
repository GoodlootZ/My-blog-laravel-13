@extends('layout.main')

@section('title')
Забыли пароль?
@endsection

@section('content')
<p>Востановление пароля</p>
<form action="{{ route('password.update') }}" method="POST">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}" >

    <label for="email">Введите почту:</label>
    <input type="email" name="email" required autocomplete="email" value="{{ @old('email') }}">

    <label for="password">Введите новый пароль:</label>
    <input type="password" name="password" required>

    <label for="password_confirmation">Повторите новый пароль:</label>
    <input type="password" name="password_confirmation" required>

    <input type="submit" value="Подтвердить">
</form>

@include('include.errors')
@include('include.messages')

@endsection
