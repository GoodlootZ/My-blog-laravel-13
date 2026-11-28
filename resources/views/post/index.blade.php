@extends('layout.main')

@section('title')
Наши записи
@endsection

@section('content')

<main class="min-h-screen bg-gray-900 px-4 py-10 text-gray-100 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-6xl">

        {{-- Заголовок и авторизация --}}
        <div class="mb-10">

            <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                <h1 class="text-3xl font-bold tracking-tight text-white">
                    Наши записи
                </h1>

                <div class="flex flex-wrap gap-3">

                    @guest
                        <a href="{{ route('login') }}"
                        class="rounded-xl border border-gray-600 px-5 py-3 text-center font-medium text-gray-300 transition hover:border-blue-500 hover:text-blue-400">
                            Войти
                        </a>

                        <a href="{{ route('register') }}"
                        class="rounded-xl bg-blue-600 px-5 py-3 text-center font-medium text-white transition hover:bg-blue-500">
                            Создать аккаунт
                        </a>
                    @endguest

                    @auth
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <input
                                type="submit"
                                value="Выйти из аккаунта"
                                class="cursor-pointer rounded-xl border border-gray-600 px-5 py-3 font-medium text-gray-300 transition hover:border-red-500 hover:bg-red-500/10 hover:text-red-400"
                            >
                        </form>
                    @endauth

                </div>

            </div>

            <form action="{{ route('posts.index') }}" method="GET"
                class="flex flex-col gap-3 sm:flex-row">

                <input
                    type="text"
                    name="q"
                    placeholder="Что вы ищете?"
                    value="{{ request('q') }}"
                    class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-gray-100 placeholder-gray-500 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                >

                @if(request('q'))
                    <a href="{{ route('posts.index') }}"
                    class="rounded-xl border border-gray-600 px-6 py-3 text-center font-medium text-gray-300 transition hover:border-gray-500 hover:bg-gray-700">
                        Отмена
                    </a>
                @endif

                <input
                    type="submit"
                    value="Найти"
                    class="cursor-pointer rounded-xl bg-blue-600 px-7 py-3 font-medium text-white transition hover:bg-blue-500"
                >

            </form>

        </div>


        {{-- Карточки постов --}}
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

            @forelse ($posts as $post)

                <article class="flex flex-col overflow-hidden rounded-2xl border border-gray-700 bg-gray-800 shadow-lg transition duration-300 hover:-translate-y-1 hover:border-gray-600 hover:shadow-xl">

                    {{-- Изображение --}}
                    @if ($post->image && Storage::disk('public')->exists($post->image))
                        <img
                            src="{{ Storage::url($post->image) }}"
                            alt="{{ $post->title }}"
                            class="h-100 w-full object-cover"
                        >
                    @endif

                    {{-- Содержание --}}
                    <div class="flex flex-1 flex-col p-6">

                        <h2 class="mb-3 text-xl font-semibold text-white">
                            {{ $post->title }}
                        </h2>

                        <p class="mb-6 flex-1 leading-relaxed text-gray-400">
                            {{ $post->anons }}
                        </p>

                        {{-- Кнопки --}}
                        <div class="mt-auto flex flex-wrap items-center gap-3">

                            <a href="{{ route('posts.show', $post) }}"
                               class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-500">
                                Подробнее
                            </a>

                            @if (auth()->user()?->role === \App\Enum\UserRole::ADMIN)
                                <a href="{{ route('admin.posts.edit', $post) }}"
                                class="rounded-lg border border-gray-600 px-4 py-2 text-sm font-medium text-gray-300 transition hover:border-blue-500 hover:text-blue-400">
                                    Редактировать
                                </a>

                                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST">
                                    @csrf
                                    @method('DELETE')

                                    <input
                                        type="submit"
                                        value="Удалить"
                                        class="cursor-pointer rounded-lg border border-red-900/60 px-4 py-2 text-sm font-medium text-red-400 transition hover:border-red-500 hover:bg-red-500/10"
                                    >
                                </form>
                            @endif

                        </div>
                    </div>

                </article>

            @empty

                <div class="col-span-full rounded-2xl border border-gray-700 bg-gray-800 px-6 py-12 text-center">
                    <p class="text-lg font-medium text-gray-300">
                        Записи не найдены
                    </p>
                    <p class="mt-2 text-sm text-gray-500">
                        Попробуйте изменить поисковый запрос
                    </p>
                </div>

            @endforelse

        </div>

        {{-- Кнопки администратора --}}
        @if (auth()->user()?->role === \App\Enum\UserRole::ADMIN)
            <div class="mt-8 flex flex-wrap justify-center gap-4">

                <a href="{{ route('admin.posts.create') }}"
                class="rounded-xl bg-blue-600 px-6 py-3 font-medium text-white transition hover:bg-blue-500">
                    Создать запись
                </a>

                <a href="{{ route('admin.adminIndex') }}"
                class="rounded-xl bg-blue-600 px-6 py-3 font-medium text-white transition hover:bg-blue-500">
                    К админ-панели
                </a>

            </div>
        @endif

        {{-- Пагинация --}}
        <div class="mt-10 flex justify-center">
            {{ $posts->withQueryString()->links() }}
        </div>

        @include('include.errors')
        @include('include.messages')

    </div>

</main>

@endsection
