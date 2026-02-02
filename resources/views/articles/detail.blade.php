@extends('layouts.app')

@section('content')
    <div class="container" style="max-width: 800px">
        <div class="card mb-2 border-primary">
            <div class="card-body">
                <h4 class="card-title">{{ $article->title }}</h4>
                <div class="text-muted">
                    <b>Category:</b> {{ $article->category->name }},
                    {{ $article->created_at }}
                </div>
                <p>
                    {{ $article->body }}
                </p>
                @auth
                <a href="{{ url("/articles/delete/$article->id") }}"
                    class="btn btn-sm btn-outline-danger">
                    Delete
                </a>
                @endauth
            </div>
        </div>

        <ul class="mt-4 list-group">
            <li class="list-group-item active">
                Comments ({{ count($article->comments) }})
            </li>
            @foreach ($article->comments as $comment)
                @auth
                <li class="list-group-item">
                    <a href="{{ url("/comments/delete/$comment->id")}}" class="btn-close float-end"></a>
                    {{ $comment->content }}
                </li>
                @endauth
            @endforeach
        </ul>
        @auth
        <form action="{{ url("/comments/add") }}" method="post">
            @csrf
            <input type="hidden" name="article_id" value="{{ $article->id }}">
            <textarea name="content" class="form-control my-2"></textarea>
            <button class="btn btn-secondary">Add Comment</button>
        </form>
        @endauth
    </div>
@endsection