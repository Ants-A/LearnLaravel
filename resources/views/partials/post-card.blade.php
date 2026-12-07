<div class="card bg-base-100 shadow-sm">
    <div class="card-body">
        <h2 class="card-title">{{ $post->title }}</h2>
        <p>{{ \Illuminate\Support\Str::limit($post->body, 150) }}</p>
        <div class="card-actions justify-end">
            <a class="btn btn-primary" href="{{ route('posts.show', $post) }}">Loe edasi</a>
        </div>
    </div>
</div>
