@if ($errors->any())

    <div class="mb-6 flex items-start gap-3 rounded-xl border border-red-800/70 bg-red-950/40 p-4 text-red-300 shadow-lg">

        <svg class="mt-0.5 h-5 w-5 shrink-0"
             xmlns="http://www.w3.org/2000/svg"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M6 18L18 6M6 6l12 12"/>
        </svg>

        <div>
            <p class="font-semibold">Ошибка!</p>

            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-200">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>

    </div>

@endif
