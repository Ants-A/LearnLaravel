@extends('partials.layout')
@section('content')
    <h1 class="text-3xl font-bold my-6">Uus postitus</h1>
    <form method="POST" action="{{ route('admin.posts.store') }}">
        @csrf
        @include('admin.posts._form')
    </form>
@endsection
