@extends('layout.main')

@section('title')
Забыли пароль?
@endsection

@section('content')
<p>Востановление пароля</p>
<form action="forgot-password" method="POST">
    @csrf
    <label for="email">Введите почту от аккаунта:</label>
    <input type="email" name="email" required autocomplete="email" value="{{ @old('email') }}">

    <input type="submit" value="Отправить письмо">
</form>

@include('include.errors')
@include('include.messages')

@endsection
