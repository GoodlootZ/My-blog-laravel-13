@extends('layout.main')

@section('title')
Подтвердите вашу почту
@endsection

@section('content')

<main class="flex min-h-screen items-center justify-center bg-gray-900 px-4 py-10 text-gray-100">

    <div class="w-full max-w-md rounded-2xl border border-gray-700 bg-gray-800 p-8 shadow-xl">

        {{-- Заголовок --}}
        <div class="mb-8 text-center">

            <div class="mb-5 flex justify-center">
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-blue-500/10">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-8 w-8 text-blue-400"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.5">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M21.75 6.75v10.5A2.25 2.25 0 0 1 19.5 19.5h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0-9.75 6.75L2.25 6.75" />

                    </svg>
                </div>
            </div>

            <h1 class="mb-3 text-2xl font-bold text-white">
                Подтверждение почты
            </h1>

            <p class="text-sm leading-relaxed text-gray-400">
                Для завершения регистрации необходимо подтвердить адрес электронной почты.
            </p>

        </div>

        {{-- Информационный блок --}}
        <div class="mb-6 rounded-xl border border-blue-500/20 bg-blue-500/10 p-4">

            <p class="text-sm leading-relaxed text-blue-300">
                На ваш почтовый ящик было отправлено письмо со ссылкой для подтверждения почты.
                Перейдите по ссылке из письма, чтобы активировать аккаунт.
            </p>

        </div>

        {{-- Повторная отправка письма --}}
        <form action="{{ route('verification.send') }}" method="POST">
            @csrf

            <input
                type="submit"
                value="Отправить письмо повторно"
                class="w-full cursor-pointer rounded-xl bg-blue-600 px-6 py-3 font-medium text-white transition hover:bg-blue-500"
            >
        </form>

        {{-- Дополнительные ссылки --}}
        <div class="mt-6 flex flex-col items-center gap-3 text-sm">

            <a href="{{ route('register') }}"
               class="text-gray-400 transition hover:text-blue-400">
                Ещё нет аккаунта? Создайте!
            </a>

            <a href="{{ route('password.request') }}"
               class="text-gray-400 transition hover:text-blue-400">
                Забыли пароль?
            </a>

        </div>

        @include('include.errors')
        @include('include.messages')

    </div>

</main>

@endsection

