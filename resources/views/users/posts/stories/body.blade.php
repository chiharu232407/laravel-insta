<div class="d-flex gap-3 overflow-auto mb-4 pb-2">

    {{-- ここから：ストーリーズ1件ぶん（この塊をくり返す） --}}
    @foreach ($all_stories as $story)
        <div class="text-center" style="width: 70px;">
        <button type="button" class="border-0 bg-transparent p-0"
                data-bs-toggle="modal" data-bs-target="#show-story-{{ $story->id }}">
            {{-- アバターがあるとき --}}
            @if ($story->user->avatar)
                <img src="{{ $story->user->avatar }}" alt="{{ $story->user->name }}" class="rounded-circle avatar-md border border-3 border-primary">
            @else
                {{-- アバターがないとき --}}
            <i class="fa-solid fa-circle-user text-secondary icon-md"></i>
            @endif
        </button>
        <p class="small text-truncate mb-0">{{$story->user->name}}</p>

        {{-- ここにモーダルを差し込む --}}
        @include('users.posts.stories.modals.show')
    </div>
    {{-- ここまで --}}
    @endforeach
    

</div>