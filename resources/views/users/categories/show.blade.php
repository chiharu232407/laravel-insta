@extends('layouts.app')

@section('title', 'Category')

@section('content')
    <h2 class="mb-4">{{ $category->name }}</h2>

    <div class="row">
        @forelse ($category->categoryPosts as $category_post)
            @if ($category_post->post)
                <div class="col-lg-4 col-md-6 mb-4">
                    <a href="{{ route('posts.show', $category_post->post) }}">
                        <img src="{{ $category_post->post->image  }}" alt="post image" class="grid-img">
                    </a>
                </div>
            @endif
        @empty
            <h3 class="text-muted text-center">No Posts Yet</h3>
        @endforelse
    </div>
@endsection