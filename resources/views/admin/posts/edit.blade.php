@extends('partials.layout')
@section('content')
    <h1 class="text-3xl font-bold my-6">Muuda postitust</h1>
    <form method="POST" action="{{ route('admin.posts.update', $post) }}">
        @csrf
        @method('PUT')
        @include('admin.posts._form')
    </form>
@endsection
