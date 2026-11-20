@extends('layout.main')

@section('title')
Наши записи
@endsection

@section('content')

<main>
    <div>
        <form action="{{ route('posts.index') }}" method="GET">
            <input type="text" name="q" placeholder="Что вы ищете?" value="{{ request('q') }}">
            <input type="submit" value="Найти">
        </form>
    </div>
    <table class="crud-table table-wrapper">
        <thead>
            <tr>
                <th>Id</th>
                <th>slug</th>
                <th>Название</th>
                <th>Краткий текст</th>
                <th>Текст</th>
                <th>Опубликованно</th>
                <th>Когда опубликованно</th>
                <th>Изображение</th>
                <th>Id создателя</th>
                <th>Создано</th>
                <th>Изменено</th>
                <th>Подробнее</th>
                <th>Редактировать</th>
                <th>Удалить</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($posts as $post)
            <tr>
                <td>{{ $post->id }}</td>
                <td>{{ $post->slug }}</td>
                <td>{{ $post->title }}</td>
                <td>{{ $post->anons }}</td>
                <td >{{ $post->body }}</td>
                <td >{{ $post->is_published }}</td>
                <td >{{ $post->published_at }}</td>
                <td >@if ($post->image && Storage::disk('public')->exists($post->image))
                        <img
                            src="{{ Storage::url($post->image) }}"
                            alt="{{ $post->title }}"
                        >
                    @endif
                </td>
                <td >{{ $post->user_id }}</td>
                <td>{{ $post->created_at}}</td>
                <td>{{ $post->updated_at}}</td>
                <td><a href="{{ route('posts.show', $post)}}" class="btn">Подробнее</a></td>
                <td><a href="{{ route('admin.posts.edit', $post)}}" class="btn btn-edit">Редактировать</a></td>
                <td>
                    <form action="{{ route('admin.posts.destroy', $post) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <input type="submit" class="btn btn-delete" value="Удалить">
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</main>
<div class="pagination-wrapper">
    {{ $posts->links() }}
</div>
<br>
<a href="{{ route('admin.posts.create') }}" class="btn">Создать</a>

@include('include.errors')
@include('include.messages')

@endsection
