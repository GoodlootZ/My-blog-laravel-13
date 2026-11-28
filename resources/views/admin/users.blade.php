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
            <p class="mt-1 text-sm text-gray-400">Управление пользователями</p>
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
            >
        </form>
    </div>

    {{-- Поиск --}}
    <div class="mb-6 rounded-xl border border-gray-700 bg-gray-800 p-4">
        <form action="{{ route('admin.adminUsers') }}" method="GET"
              class="flex flex-col gap-3 sm:flex-row">

            <input
                type="text"
                name="q"
                placeholder="Поиск по пользователям..."
                value="{{ request('q') }}"
                class="w-full rounded-lg border border-gray-600 bg-gray-900 px-4 py-2.5 text-sm text-gray-100 placeholder-gray-500 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
            >

            @if(request('q'))
                <a href="{{ route('admin.adminUsers') }}"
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
                    <th class="px-4 py-4">Имя</th>
                    <th class="px-4 py-4">Почта</th>
                    <th class="px-4 py-4">ХэшПароля</th>
                    <th class="px-4 py-4">Роль</th>
                    <th class="px-4 py-4">Создано</th>
                    <th class="px-4 py-4">Подтверждено</th>
                    <th class="px-4 py-4">Действия</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-700">

                @foreach ($users as $user)
                    <tr class="transition hover:bg-gray-700/40">

                        <td class="px-4 py-4 text-gray-400">
                            {{ $user->id }}
                        </td>

                        <td class="max-w-40 truncate px-4 py-4 text-gray-400">
                            {{ $user->name }}
                        </td>

                        <td class="max-w-48 px-4 py-4 font-medium text-gray-100">
                            {{ $user->email }}
                        </td>

                        <td class="max-w-52 px-4 py-4">
                            <p class="line-clamp-2">{{ $user->password }}</p>
                        </td>

                        <td class="max-w-52 px-4 py-4">
                            <p class="line-clamp-2">{{ $user->role }}</p>
                        </td>

                        <td class="px-4 py-4 text-gray-400">
                            {{ $user->created_at }}
                        </td>

                        <td class="px-4 py-4 text-gray-400">
                            {{ $user->email_verified_at }}
                        </td>

                        <td class="px-4 py-4 text-gray-400">
                            <select class="change-role" name="role" data-id="{{ $user->id }}">
                                <option value="user" {{ $user->role->value === 'user'? 'selected':''}}>
                                    Пользователь
                                </option>
                                <option value="admin" {{ $user->role->value === 'admin'? 'selected':''}}>
                                    Админ
                                </option>
                            </select>
                        </td>

                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>

    {{-- Пагинация --}}
    <div class="mt-6">
        {{ $users->withQueryString()->links() }}
    </div>

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-center">
        <a href="{{ route('admin.adminIndex') }}"
            class="rounded-xl items-center bg-blue-600 px-6 py-3 font-medium text-white transition hover:bg-blue-500">
            К постам
        </a>

        <a href="{{ route('posts.index') }}"
            class="inline-block rounded-xl border border-gray-600 px-5 py-3 font-medium text-gray-300 transition hover:border-gray-500 hover:bg-gray-700">
            Вернуться на главную
        </a>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded',()=>{
            document.querySelectorAll('.change-role').forEach(select =>{
                select.addEventListener('change',async (e)=>{
                    const userId = e.target.dataset.id;
                    const newRole = e.target.value;

                    try{
                        const response = await fetch(`users/${userId}/role`,{
                            method: "PATCH",
                            headers:{
                                "Content-Type": "aplication/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({role: newRole})

                        });

                        if(!response.ok)throw new Error("Ошибка при обновлении роли");

                        const json = await response.json();
                        console.log(json.messages)
                    }catch(error){
                        alert("Не удалось обновить роль");
                        console.error(error);
                    }
                })
            })
        });
    </script>

</main>

@endsection
