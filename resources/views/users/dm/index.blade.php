@extends('layouts.app')

@section('content')
    <h1 class="h5 fw-bold mb-3">Messages</h1>

    <div class="list-group">
        @forelse ($partners as $partner)
            <a href="{{ route('dm.show', $partner->id) }}"
                class="list-group-item list-group-item-action">{{ $partner->name }}</a>
        @empty
            <p class="text-muted">No message yet</p>
        @endforelse
    </div>

    <h2 class="h5 fw-bold mt-4 mb-3">New message</h2>

    <div class="list-group">
        @foreach ($all_users as $user)
            <a href="{{ route('dm.show', $user->id) }}" class="list-group-item list-group-item-action">{{$user->name}}</a>
        @endforeach
    </div>
@endsection
