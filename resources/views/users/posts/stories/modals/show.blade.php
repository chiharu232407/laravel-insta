<div class="modal fade" id="show-story-{{ $story->id }}">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center gap-2">
                    {{-- アバターがあるとき --}}
                    @if ($story->user->avatar)
                    <img src="{{ $story->user->avatar }}" alt="{{$story->user->name}}" class="rounded-circle avatar-sm">
                    @else
                    {{-- アバターがないとき --}}
                    <i class="fa-solid fa-circle-user text-secondary icon-sm"></i>    
                    @endif
                    
                    <span class="fw-bold">{{$story->user->name}}</span>
                    <span class="text-muted small">{{$story->created_at}}</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                {{-- 画像があるときだけ --}}
                @if ($story->image)
                <img src="{{ $story->image }}" alt="" class="img-fluid rounded mb-3">
                @endif

                {{-- 文字 --}}
                <p class="mb-0">{{$story->body}}</p>
            </div>
        </div>
    </div>
</div>