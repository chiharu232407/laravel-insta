@forelse ($messages as $message)
    @if ($message->sender_id === Auth::user()->id)
        {{-- 自分のメッセージ --}}
        <div class="d-flex justify-content-end mb-2">
            <div class="bg-primary text-white rounded-4 px-3 py-2">
                {{ $message->body }}
            </div>
        </div>
    @else
        {{-- 相手のメッセージ --}}
        <div class="d-flex justify-content-start mb-2">
            <div class="bg-white rounded-4 px-3 py-2">{{ $message->body }}</div>
        </div>
    @endif
@empty
    <p class="text-muted text-center">No messages yet.</p>
@endforelse
