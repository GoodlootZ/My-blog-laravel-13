@extends('layout.main')

@section('title')
Редактирование записи
@endsection

@section('content')

<main class="min-h-screen bg-gray-900 px-4 py-10 text-gray-100 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-3xl">

        <div class="mb-8">
            <h1 class="text-3xl font-bold tracking-tight text-white">
                Редактирование записи
            </h1>
            <p class="mt-2 text-gray-400">
                Измените необходимые данные записи
            </p>
        </div>

        <form action="{{ route('admin.posts.update', $post) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6 rounded-2xl border border-gray-700 bg-gray-800 p-6 shadow-lg sm:p-8">

            @csrf
            @method('PUT')

            <div class="space-y-2">
                <label for="title" class="block text-sm font-medium text-gray-300">
                    Название записи
                </label>

                <input type="text"
                       name="title"
                       id="title"
                       value="{{ old('title', $post->title) }}"
                       class="w-full rounded-xl border border-gray-700 bg-gray-900 px-4 py-3 text-gray-100 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>

            <div class="space-y-2">
                <label for="anons" class="block text-sm font-medium text-gray-300">
                    Анонс записи
                </label>

                <input type="text"
                       name="anons"
                       id="anons"
                       value="{{ old('anons', $post->anons) }}"
                       class="w-full rounded-xl border border-gray-700 bg-gray-900 px-4 py-3 text-gray-100 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>

            <div class="space-y-2">
                <label for="body" class="block text-sm font-medium text-gray-300">
                    Текст записи
                </label>

                <textarea name="body"
                          id="body"
                          rows="10"
                          class="w-full resize-y rounded-xl border border-gray-700 bg-gray-900 px-4 py-3 text-gray-100 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">{{ old('body', $post->body) }}</textarea>
            </div>

            <div class="space-y-3">
                <label for="image" class="block text-sm font-medium text-gray-300">
                    Изображение
                </label>

                <input type="file"
                       name="image"
                       id="image"
                       accept="image/*"
                       class="block w-full cursor-pointer rounded-xl border border-gray-700 bg-gray-900 text-sm text-gray-400 file:mr-4 file:cursor-pointer file:border-0 file:bg-gray-700 file:px-4 file:py-3 file:text-gray-200 hover:file:bg-gray-600">

                @if($post->image && Storage::disk('public')->exists($post->image))
                    <div class="rounded-xl border border-gray-700 bg-gray-900 p-3">
                        <p class="mb-3 text-sm text-gray-400">
                            Текущее изображение
                        </p>

                        <img src="{{ Storage::url($post->image) }}"
                             alt="{{ $post->title }}"
                             class="max-h-72 w-full rounded-lg object-contain">
                    </div>
                @endif
            </div>

            <div class="space-y-4">

                <div class="flex items-center gap-3 rounded-xl border border-gray-700 bg-gray-900 p-4">
                    <input type="checkbox"
                           name="remove_image"
                           id="remove_image"
                           @checked(old('remove_image', false))
                           class="h-5 w-5 rounded border-gray-600 bg-gray-800 text-red-600 focus:ring-red-500">

                    <label for="remove_image" class="cursor-pointer text-sm font-medium text-gray-300">
                        Удалить текущее изображение
                    </label>
                </div>

                <div class="flex items-center gap-3 rounded-xl border border-gray-700 bg-gray-900 p-4">
                    <input type="checkbox"
                           name="is_published"
                           id="is_published"
                           @checked(old('is_published', $post->is_published))
                           class="h-5 w-5 rounded border-gray-600 bg-gray-800 text-blue-600 focus:ring-blue-500">

                    <label for="is_published" class="cursor-pointer text-sm font-medium text-gray-300">
                        Опубликовать сейчас
                    </label>
                </div>

            </div>

            <div class="flex flex-col gap-3 border-t border-gray-700 pt-6 sm:flex-row">

                <input type="submit"
                       value="Сохранить изменения"
                       class="cursor-pointer rounded-xl bg-blue-600 px-6 py-3 font-medium text-white transition hover:bg-blue-500">

                <a href="{{ route('admin.adminIndex') }}"
                   class="rounded-xl border border-gray-600 px-6 py-3 text-center font-medium text-gray-300 transition hover:border-gray-500 hover:bg-gray-700">
                    Вернуться к панели
                </a>

                <a href="{{ route('posts.index') }}"
                   class="rounded-xl border border-gray-600 px-6 py-3 text-center font-medium text-gray-300 transition hover:border-gray-500 hover:bg-gray-700">
                    Вернуться на главную
                </a>

            </div>

        </form>

        @include('include.errors')
        @include('include.messages')

    </div>

</main>

@endsection
