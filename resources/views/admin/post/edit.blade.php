@extends('layout.main')

@section('title')
Изменение
@endsection

@section('content')
<form action="{{ route('posts.update', $post ) }}" method="POST" class="crud-form">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="name">Введите название записи</label>
        <input type="text" name="title" id="title" value="{{ $post->title }}">

        <label for="anons">Введите анонс записи</label>
        <input type="text" name="anons" id="anons" value="{{ $post->anons }}">

        <label for="body">Введите текст записи</label>
        <textarea name="body" id="body" >{{ $post->body }}</textarea>

        <label for="is_published">Опубликовать сейчас</label>
        <input type="checkbox" name="is_published" id="is_published" @checked(old('is_published', $post->is_published))>
    </div>


    <div class="form-actions">
        <input type="submit" class="btn" value="Изменить">
        <a href="{{ route('posts.index') }}" class="btn btn-cancel">Вернуться на главную</a>
    </div>

</form>

@include('include.errors')
@include('include.messages')
@endsection
