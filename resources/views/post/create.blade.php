@extends('layout.main')

@section('title')
Создание
@endsection

@section('content')

<form action="{{ route('admin.posts.store') }}" method="POST" class="crud-form" enctype="multipart/form-data">
    @csrf
    <label for="title" class="form-group">Введите название</label>
    <input type="text" name="title" id="title" value="{{ old('title') }}">

    <label for="anons" class="form-group">Введите анонс</label>
    <input type="text" name="anons" id="anons" value="{{ old('anons') }}">

    <label for="body" class="form-group">Введите текст</label>
    <textarea name="body" id="body">{{ old('body') }}</textarea>

    <label for="image">Изображение</label>
    <input type="file" name="image" id="image" accept="image/*">

    <label for="is_published" class="form-group">Опубликовать сейчас</label>
    <input type="checkbox" name="is_published" id="is_published" @checked(old('is_published'))>

    <div class="form-actions">
        <input type="submit" class="btn " value="Создать">
        <a href="{{ route('posts.index') }}" class="btn btn-cancel">Вернуться на главную</a>
    </div>
</form>

@include('include.errors')
@include('include.messages')

@endsection
