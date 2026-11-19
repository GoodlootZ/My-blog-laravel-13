@if (session('messages'))
    <div class="messages">
        {{ session('messages') }}
    </div>
@endif
