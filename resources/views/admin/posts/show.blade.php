@extends('partials.layout')
@section('content')
    <article class="my-6 flex flex-col gap-4">
        <h1 class="text-3xl font-bold">{{ $post->title }}</h1>
        <p class="whitespace-pre-wrap">{{ $post->body }}</p>
        <div class="flex gap-2">
            <a class="btn btn-primary" href="{{ route('admin.posts.edit', $post) }}">Muuda</a>
            <a class="btn" href="{{ route('admin.posts.index') }}">Tagasi</a>
        </div>
    </article>
@endsection
