<?php

use App\Models\Post;
use App\Models\User;

it('redirects guests from every admin post action', function () {
    $post = Post::factory()->create();

    foreach ([
        ['get', '/admin/posts'], ['get', '/admin/posts/create'],
        ['post', '/admin/posts'], ['get', "/admin/posts/{$post->id}"],
        ['get', "/admin/posts/{$post->id}/edit"], ['put', "/admin/posts/{$post->id}"],
        ['delete', "/admin/posts/{$post->id}"],
    ] as [$method, $url]) {
        $this->$method($url)->assertRedirect(route('login'));
    }
});

it('shows paginated posts newest first in administration', function () {
    $old = Post::factory()->create(['title' => 'Oldest post', 'created_at' => now()->subDays(30)]);
    Post::factory()->count(20)->create(['created_at' => now()->subDay()]);
    $new = Post::factory()->create(['title' => 'Newest post', 'created_at' => now()]);

    $this->actingAs(User::factory()->create())->get(route('admin.posts.index'))
        ->assertOk()->assertSee($new->title)->assertDontSee($old->title);
    $this->get(route('admin.posts.index', ['page' => 2]))->assertOk()->assertSee($old->title);
});

it('shows the create form and stores a validated post', function () {
    $this->actingAs(User::factory()->create())->get(route('admin.posts.create'))->assertOk();
    $this->post(route('admin.posts.store'), ['title' => 'New post', 'body' => 'New body'])
        ->assertRedirect(route('admin.posts.index'))->assertSessionHas('status');
    $this->assertDatabaseHas('posts', ['title' => 'New post', 'body' => 'New body']);
});

it('shows and edits an existing post', function () {
    $post = Post::factory()->create(['title' => 'Old title', 'body' => 'Old body']);
    $this->actingAs(User::factory()->create())->get(route('admin.posts.show', $post))->assertOk()->assertSee('Old body');
    $this->get(route('admin.posts.edit', $post))->assertOk()->assertSee('Old title')->assertSee('Old body');
    $this->put(route('admin.posts.update', $post), ['title' => 'New title', 'body' => 'Updated body'])
        ->assertRedirect(route('admin.posts.index'))->assertSessionHas('status');
    $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'New title', 'body' => 'Updated body']);
});

it('deletes an existing post', function () {
    $post = Post::factory()->create();
    $this->actingAs(User::factory()->create())->delete(route('admin.posts.destroy', $post))
        ->assertRedirect(route('admin.posts.index'))->assertSessionHas('status');
    $this->assertModelMissing($post);
});

it('rejects invalid post submissions and preserves existing data', function () {
    $post = Post::factory()->create(['title' => 'Original', 'body' => 'Original body']);
    $this->actingAs(User::factory()->create())->from(route('admin.posts.create'))
        ->post(route('admin.posts.store'), ['title' => '', 'body' => ''])
        ->assertRedirect(route('admin.posts.create'))->assertSessionHasErrors(['title', 'body']);
    $this->from(route('admin.posts.edit', $post))
        ->put(route('admin.posts.update', $post), ['title' => str_repeat('a', 256), 'body' => ''])
        ->assertRedirect(route('admin.posts.edit', $post))->assertSessionHasErrors(['title', 'body']);
    $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'Original', 'body' => 'Original body']);
});

it('renders validation errors and retains submitted values', function () {
    $this->actingAs(User::factory()->create())->from(route('admin.posts.create'))
        ->post(route('admin.posts.store'), ['title' => 'Retained title', 'body' => ''])
        ->assertRedirect(route('admin.posts.create'));

    $this->get(route('admin.posts.create'))->assertOk()
        ->assertSee('Retained title')->assertSee('The body field is required.');
});

it('displays the correct navigation for guests and authenticated users', function () {
    $this->get(route('home'))->assertOk()->assertSee(route('login'))->assertSee(route('register'))
        ->assertDontSee(route('admin.posts.create'));
    $this->actingAs(User::factory()->create())->get(route('home'))->assertOk()
        ->assertSee(route('admin.posts.index'))->assertSee(route('admin.posts.create'))
        ->assertSee(route('dashboard'))->assertSee(route('profile.edit'))->assertSee(route('logout'));
});

it('shows public post excerpts and full escaped content', function () {
    $post = Post::factory()->create(['title' => 'Public post', 'body' => str_repeat('a', 160).'<script>bad</script>']);
    $this->get(route('home'))->assertOk()->assertSee(route('posts.show', $post))->assertDontSee('<script>bad</script>', false);
    $this->get(route('posts.show', $post))->assertOk()->assertSee('Public post')->assertSee('&lt;script&gt;bad&lt;/script&gt;', false)->assertDontSee('<script>bad</script>', false);
});
