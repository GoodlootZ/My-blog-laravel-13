@extends('layout.main')

@section('title')
Изменение
@endsection

@section('content')
<form action="{{ route('admin.posts.update', $post ) }}" method="POST" class="crud-form" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="name">Введите название записи</label>
        <input type="text" name="title" id="title" value="{{ old('title',$post->title) }}">

        <label for="anons">Введите анонс записи</label>
        <input type="text" name="anons" id="anons" value="{{ old('anons',$post->title) }}">

        <label for="body">Введите текст записи</label>
        <textarea name="body" id="body" >{{ old('body',$post->title) }}</textarea>

        <label for="image">Изображение</label>
        <input type="file" name="image" id="image" accept="image/*">

        <label for="remove_image" class="form-group">Удалить изображение</label>
        <input type="checkbox" name="remove_image" id="remove_image" @checked(old('remove_image',false))>

        @if($post->image)
        <img src="{{ Storage::url($post->image) }}" alt="Изображение">
        @endif

        <label for="is_published">Опубликовать сейчас</label>
        <input type="checkbox" name="is_published" id="is_published" @checked(old('is_published',$post->is_published))>
    </div>


    <div class="form-actions">
        <input type="submit" class="btn" value="Изменить">
        <a href="{{ route('posts.index') }}" class="btn btn-cancel">Вернуться на главную</a>
    </div>

</form>

@include('include.errors')
@include('include.messages')
@endsection
