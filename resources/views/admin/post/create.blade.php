@extends('layout.main')

@section('title')
Создание
@endsection

@section('content')

<form action="{{ route('posts.store') }}" method="POST" class="crud-form">
    @csrf
    <label for="title" class="form-group">Введите название записи</label>
    <input type="text" name="title" id="title">

    <label for="anons" class="form-group">Введите анонс записи</label>
    <input type="text" name="anons" id="anons">

    <label for="body" class="form-group">Введите текст записи</label>
    <textarea name="body" id="body"></textarea>

    <label for="is_published" class="form-group">Опубликовать сейчас</label>
    <input type="checkbox" name="is_published" id="is_published">

    <div class="form-actions">
        <input type="submit" class="btn " value="Создать">
        <a href="{{ route('posts.index') }}" class="btn btn-cancel">Вернуться на главную</a>
    </div>
</form>

@include('include.errors')
@include('include.messages')

@endsection
