@extends('layout.main')

@section('title')
{{ $post->title }}
@endsection

@section('content')

<main class="min-h-screen bg-gray-900 px-4 py-10 text-gray-100 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-4xl">

        <article class="overflow-hidden rounded-2xl border border-gray-700 bg-gray-800 shadow-lg">

            @if($post->image && Storage::disk('public')->exists($post->image))
                <img src="{{ Storage::url($post->image) }}"
                     alt="{{ $post->title }}"
                     class="max-h-[500px] w-full object-contain">
            @endif

            <div class="p-6 sm:p-10">

                <h1 class="mb-6 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                    {{ $post->title }}
                </h1>

                <div class="mb-8 rounded-xl border-l-4 border-blue-500 bg-gray-900 p-5">
                    <p class="text-lg leading-relaxed text-gray-300">
                        {{ $post->anons }}
                    </p>
                </div>

                <div class="whitespace-pre-line text-base leading-8 text-gray-300">
                    {{ $post->body }}
                </div>

                <div class="mt-10 border-t border-gray-700 pt-6">

                    @if($post->is_published)

                        <p class="text-sm text-gray-500">
                            Опубликовано:
                            <span class="text-gray-300">
                                {{ $post->published_at }}
                            </span>
                        </p>

                    @else

                        <p class="text-sm text-yellow-500 mb-10">
                            Ещё не опубликовано
                        </p>

                    @endif

                </div>

                <div class="flex flex-wrap justify-center gap-4">

                    <a href="{{ route('posts.index') }}"
                    class="inline-block rounded-xl border border-gray-600 px-5 py-3 font-medium text-gray-300 transition hover:border-gray-500 hover:bg-gray-700">
                        Вернуться на главную
                    </a>

                    @if (auth()->user()?->role === \App\Enum\UserRole::ADMIN)

                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <input
                                type="submit"
                                value="Удалить"
                                class="cursor-pointer rounded-xl border border-red-900/60 px-5 py-3 font-medium text-red-400 transition hover:border-red-500 hover:bg-red-500/10"
                            >
                        </form>

                        <a href="{{ route('admin.posts.edit', $post) }}"
                        class="inline-block rounded-xl bg-blue-600 px-5 py-3 font-medium text-white transition hover:bg-blue-500">
                            Редактировать
                        </a>

                        <a href="{{ route('admin.adminIndex') }}"
                        class="inline-block rounded-xl bg-blue-600 px-5 py-3 font-medium text-white transition hover:bg-blue-500">
                            К админ-панели
                        </a>

                    @endif

                </div>

            </div>

        </article>



        @include('include.errors')
        @include('include.messages')

    </div>

</main>

@endsection
