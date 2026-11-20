@extends('layout.main')

@section('title')
Подробнее о посте
@endsection

@section('content')

<div class="record-details">

    <label for="name" class="record-label">Название записи:</label>
    <p class="record-value" name="title" id="title">{{ $post->title }}</p>

    <label for="anons" class="record-label">Анонс записи:</label>
    <p class="record-value" name="anons" id="anons">{{ $post->anons }}</p>

    <label for="body" class="record-label">Текст записи:</label>
    <p class="record-value" name="body" id="body">{{ $post->body }}</p>

    @if($post->image)
    <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}">
    @endif

    @if($post->is_published)
    <label for="published_at" class="record-label">Опубликовано </label>
    <p class="record-value" name="published_at" id="published_at">{{ $post->published_at }}</p>
    @else
    <p>Ещё не опубликовано</p>
    @endif

</div>

<form action="{{ route('admin.posts.destroy', $post) }}" method="POST">
    @csrf
    @method('DELETE')
    <div class="record-actions">
        <input type="submit" class="btn btn-delete" value="Удалить">

        <a href="{{ route('admin.posts.edit', $post) }}" class="btn">Редактировать</a>

        <a href="{{ route('posts.index') }}" class="btn btn-cancel">Вернуться на главную</a>
    </div>
</form>


@include('include.errors')
@include('include.messages')

@endsection
