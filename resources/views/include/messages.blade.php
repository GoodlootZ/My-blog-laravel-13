{{-- Успешное сообщение --}}
@if (session('messages'))
    <div class="mb-6 flex items-start gap-3 rounded-xl border border-green-800/70 bg-green-950/40 p-4 text-green-300 shadow-lg">

        <svg class="mt-0.5 h-5 w-5 shrink-0"
             xmlns="http://www.w3.org/2000/svg"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M5 13l4 4L19 7"/>
        </svg>

        <div>
            <p class="font-semibold">Успешно!</p>
            <p class="mt-1 text-sm text-green-200">
                {{ session('messages') }}
            </p>
        </div>

    </div>
@endif
