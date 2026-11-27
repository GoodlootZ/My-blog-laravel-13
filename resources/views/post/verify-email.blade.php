@extends('layout.main')

@section('title')
Подтвердите вашу почту
@endsection

@section('content')
<p>Подтверждение почты</p>
<form action="{{route('verification.send') }}" method="POST">
    @csrf

    <p>На ваш почтовый ящик было отправлено письмо с ссылкой для подтверждения почты</p>

    <input type="submit" value="Отправить письмо повторно">
</form>

<a href="{{ route('register') }}">Ещё нет аккаута? Создайте!</a>
<a href="{{ route('password.request') }}">Забыли пароль?</a>

@include('include.errors')
@include('include.messages')

@endsection
