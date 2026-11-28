@extends('layout.main')

@section('title')
Наши записи
@endsection

@section('content')

<main class="min-h-screen bg-gray-900 px-4 py-10 text-gray-100 sm:px-6 lg:px-8">

    {{-- Заголовок --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-100">Админ-панель</h1>
            <p class="mt-1 text-sm text-gray-400">Управление записями блога</p>
        </div>

        <a href="{{ route('admin.posts.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-500">
            + Создать пост
        </a>

        <form action="{{ route('logout') }}" method="POST"
        class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-500">
            @csrf

            <input
                type="submit"
                @auth value="Выйти из аккаута" @endauth

            + Создать пост
            >
        </form>
    </div>

    {{-- Поиск --}}
    <div class="mb-6 rounded-xl border border-gray-700 bg-gray-800 p-4">
        <form action="{{ route('admin.adminIndex') }}" method="GET"
              class="flex flex-col gap-3 sm:flex-row">

            <input
                type="text"
                name="q"
                placeholder="Поиск по записям..."
                value="{{ request('q') }}"
                class="w-full rounded-lg border border-gray-600 bg-gray-900 px-4 py-2.5 text-sm text-gray-100 placeholder-gray-500 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
            >

            @if(request('q'))
                <a href="{{ route('admin.adminIndex') }}"
                   class="rounded-xl border border-gray-600 px-6 py-3 text-center font-medium text-gray-300 transition hover:border-gray-500 hover:bg-gray-700">
                    Отмена
                </a>
            @endif

            <button type="submit"
                    class="rounded-lg bg-gray-700 px-6 py-2.5 text-sm font-medium text-white transition hover:bg-gray-600">
                Найти
            </button>
        </form>
    </div>

    {{-- Сообщения --}}
    @include('include.errors')
    @include('include.messages')

    {{-- Таблица --}}
    <div class="overflow-x-auto rounded-xl border border-gray-700 bg-gray-800 shadow-lg">

        <table class="w-full min-w-[1500px] border-collapse text-left text-sm text-gray-300">

            <thead class="bg-gray-900 text-xs uppercase tracking-wider text-gray-400">
                <tr>
                    <th class="px-4 py-4">ID</th>
                    <th class="px-4 py-4">Slug</th>
                    <th class="px-4 py-4">Название</th>
                    <th class="px-4 py-4">Анонс</th>
                    <th class="px-4 py-4">Текст</th>
                    <th class="px-4 py-4">Статус</th>
                    <th class="px-4 py-4">Дата публикации</th>
                    <th class="px-4 py-4">Изображение</th>
                    <th class="px-4 py-4">Автор</th>
                    <th class="px-4 py-4">Создано</th>
                    <th class="px-4 py-4">Изменено</th>
                    <th class="px-4 py-4">Действия</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-700">

                @foreach ($posts as $post)
                    <tr class="transition hover:bg-gray-700/40">

                        <td class="px-4 py-4 text-gray-400">
                            {{ $post->id }}
                        </td>

                        <td class="max-w-40 truncate px-4 py-4 text-gray-400">
                            {{ $post->slug }}
                        </td>

                        <td class="max-w-48 px-4 py-4 font-medium text-gray-100">
                            {{ $post->title }}
                        </td>

                        <td class="max-w-52 px-4 py-4">
                            <p class="line-clamp-2">{{ $post->anons }}</p>
                        </td>

                        <td class="max-w-52 px-4 py-4">
                            <p class="line-clamp-2">{{ $post->body }}</p>
                        </td>

                        <td class="px-4 py-4">
                            @if ($post->is_published)
                                <span class="rounded-full bg-green-500/10 px-3 py-1 text-xs font-medium text-green-400">
                                    Опубликован
                                </span>
                            @else
                                <span class="rounded-full bg-yellow-500/10 px-3 py-1 text-xs font-medium text-yellow-400">
                                    Черновик
                                </span>
                            @endif
                        </td>

                        <td class="px-4 py-4 text-gray-400">
                            {{ $post->published_at }}
                        </td>

                        <td class="px-4 py-4">
                            @if ($post->image && Storage::disk('public')->exists($post->image))
                                <img
                                    src="{{ Storage::url($post->image) }}"
                                    alt="{{ $post->title }}"
                                    class="h-14 w-20 rounded-lg border border-gray-600 object-cover"
                                >
                            @else
                                <span class="text-xs text-gray-500">Нет фото</span>
                            @endif
                        </td>

                        <td class="px-4 py-4">
                            {{ $post->user_id }}
                        </td>

                        <td class="px-4 py-4 text-gray-400">
                            {{ $post->created_at }}
                        </td>

                        <td class="px-4 py-4 text-gray-400">
                            {{ $post->updated_at }}
                        </td>

                        <td class="px-4 py-4">
                            <div class="flex items-center gap-2">

                                <a href="{{ route('posts.show', $post) }}"
                                   class="rounded-lg bg-gray-700 px-3 py-2 text-xs font-medium text-gray-200 transition hover:bg-gray-600">
                                    Подробнее
                                </a>

                                <a href="{{ route('admin.posts.edit', $post) }}"
                                   class="rounded-lg bg-blue-600/20 px-3 py-2 text-xs font-medium text-blue-400 transition hover:bg-blue-600 hover:text-white">
                                    Изменить
                                </a>

                                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST"
                                      onsubmit="return confirm('Удалить этот пост?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="rounded-lg bg-red-600/20 px-3 py-2 text-xs font-medium text-red-400 transition hover:bg-red-600 hover:text-white">
                                        Удалить
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>

    {{-- Пагинация --}}
    <div class="mt-6">
        {{ $posts->withQueryString()->links() }}
    </div>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-center">
        <a href="{{ route('admin.adminUsers') }}"
            class="rounded-xl bg-blue-600 px-6 py-3 font-medium text-white transition hover:bg-blue-500">
            К пользователям
        </a>

        <a href="{{ route('posts.index') }}"
            class="inline-block rounded-xl border border-gray-600 px-5 py-3 font-medium text-gray-300 transition hover:border-gray-500 hover:bg-gray-700">
            Вернуться на главную
        </a>


    </div>


</main>

@endsection
