@extends('partials.layout')
@section('content')
    <div class="flex items-center justify-between my-6">
        <h1 class="text-3xl font-bold">Postitused</h1>
        <a class="btn btn-primary" href="{{ route('admin.posts.create') }}">Uus postitus</a>
    </div>
    <div class="overflow-x-auto">
        <table class="table">
            <thead><tr><th>ID</th><th>Pealkiri</th><th>Loodud</th><th>Tegevused</th></tr></thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr>
                        <td>{{ $post->id }}</td><td>{{ $post->title }}</td><td>{{ $post->created_at }}</td>
                        <td><div class="flex flex-wrap gap-2">
                            <a class="btn btn-sm" href="{{ route('admin.posts.show', $post) }}">Vaata</a>
                            <a class="btn btn-sm" href="{{ route('admin.posts.edit', $post) }}">Muuda</a>
                            <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Kustutan?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-error btn-sm" type="submit">Kustuta</button>
                            </form>
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="4">Postitusi ei ole.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $posts->links() }}
@endsection
