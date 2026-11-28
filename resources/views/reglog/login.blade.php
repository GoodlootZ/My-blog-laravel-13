
@extends('layout.main')

@section('title')
Вход
@endsection

@section('content')

<main class="flex min-h-screen items-center justify-center bg-gray-900 px-4 py-10 text-gray-100">

    <div class="w-full max-w-md rounded-2xl border border-gray-700 bg-gray-800 p-8 shadow-xl">

        <div class="mb-8 text-center">
            <h1 class="mb-3 text-2xl font-bold text-white">
                Вход в аккаунт
            </h1>

            <p class="text-sm text-gray-400">
                Введите свои данные для авторизации
            </p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-gray-300">
                    Электронная почта
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    autocomplete="email"
                    value="{{ old('email') }}"
                    placeholder="example@mail.com"
                    class="w-full rounded-xl border border-gray-700 bg-gray-900 px-4 py-3 text-gray-100 placeholder-gray-500 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                >
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-gray-300">
                    Пароль
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Введите пароль"
                    class="w-full rounded-xl border border-gray-700 bg-gray-900 px-4 py-3 text-gray-100 placeholder-gray-500 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                >
            </div>

            <label class="flex cursor-pointer items-center gap-3 text-sm text-gray-400">
                <input
                    type="checkbox"
                    name="remember_me"
                    value="1"
                    class="h-4 w-4 rounded border-gray-600 bg-gray-900 text-blue-600 focus:ring-blue-500"
                >
                Запомнить меня
            </label>

            <input
                type="submit"
                value="Войти"
                class="w-full cursor-pointer rounded-xl bg-blue-600 px-6 py-3 font-medium text-white transition hover:bg-blue-500"
            >
        </form>

        <div class="mt-6 flex flex-col items-center gap-3 text-sm">

            <a href="{{ route('register') }}"
               class="text-gray-400 transition hover:text-blue-400">
                Ещё нет аккаунта? Создайте!
            </a>

            <a href="{{ route('password.request') }}"
               class="text-gray-400 transition hover:text-blue-400">
                Забыли пароль?
            </a>

            <a href="{{ route('posts.index') }}"
               class="text-sm text-gray-400 transition hover:text-blue-400">
                Вернуться на главную
            </a>

        </div>

        @include('include.errors')
        @include('include.messages')

    </div>

</main>

@endsection

