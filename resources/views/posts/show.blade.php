@extends('partials.layout')
@section('content')
    <article class="my-6 flex flex-col gap-4">
        <h1 class="text-3xl font-bold">{{ $post->title }}</h1>
        <p class="whitespace-pre-wrap">{{ $post->body }}</p>
        <div><a class="btn" href="{{ route('home') }}">Tagasi avalehele</a></div>
    </article>
@endsection
