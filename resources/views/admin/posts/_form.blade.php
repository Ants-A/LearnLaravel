<div class="flex flex-col gap-4">
    <div>
        <label class="label" for="title">Pealkiri</label>
        <input class="input w-full" id="title" name="title" value="{{ old('title', $post->title ?? '') }}" required maxlength="255">
        @error('title') <p class="text-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="label" for="body">Sisu</label>
        <textarea class="textarea w-full" id="body" name="body" rows="10" required>{{ old('body', $post->body ?? '') }}</textarea>
        @error('body') <p class="text-error">{{ $message }}</p> @enderror
    </div>
    <div class="flex gap-2">
        <button class="btn btn-primary" type="submit">Salvesta</button>
        <a class="btn" href="{{ route('admin.posts.index') }}">Tagasi</a>
    </div>
</div>
