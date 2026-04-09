<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::published()
            ->withCount('comments')
            ->filter($request->only(['q', 'category', 'tag']))
            ->orderByDesc('created_at')
            ->paginate(9)
            ->withQueryString();

        $featuredPosts = Post::published()
            ->withCount('comments')
            ->orderByDesc('comments_count')
            ->limit(3)
            ->get();

        return view('posts.index', [
            'posts' => $posts,
            'categories' => Post::categories(),
            'selectedCategory' => $request->query('category', 'all'),
            'searchQuery' => $request->query('q', ''),
            'featuredPosts' => $featuredPosts,
        ]);
    }

    public function show(string $slug)
    {
        $post = Post::with(['comments' => fn ($query) => $query->orderByDesc('created_at')])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->where(function ($query) use ($post) {
                $query->where('category', $post->category);

                foreach ($post->tags as $tag) {
                    $query->orWhere('tags', 'like', "%{$tag}%");
                }
            })
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        $popularPosts = Post::published()
            ->withCount('comments')
            ->orderByDesc('comments_count')
            ->limit(3)
            ->get();

        return view('posts.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
            'popularPosts' => $popularPosts,
        ]);
    }

    public function create()
    {
        return view('posts.create', [
            'categories' => Post::categories(),
        ]);
    }

    public function store(Request $request)
    {
        $parameters = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:posts,slug'],
            'lead' => ['nullable', 'string'],
            'author' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'photo' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'tags' => ['nullable', 'string'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $post = new Post();
        $post->title = $parameters['title'];
        $post->slug = $parameters['slug'];
        $post->lead = $parameters['lead'] ?? null;
        $post->author = $request->user()?->name ?? $parameters['author'];
        $post->content = $parameters['content'];
        $post->photo = $parameters['photo'] ?? null;
        $post->category = $parameters['category'];
        $post->tags = $parameters['tags'] ?? null;
        $post->is_published = $request->boolean('is_published');
        $post->user_id = $request->user()?->id;
        $post->save();

        return redirect()->route('posts.index')->with('success', 'Post został dodany pomyślnie.');
    }

    public function edit(string $slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();

        abort_unless(auth()->check() && auth()->id() === $post->user_id, 403);

        return view('posts.create', [
            'post' => $post,
            'categories' => Post::categories(),
        ]);
    }

    public function update(Request $request, string $slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();

        abort_unless(auth()->check() && auth()->id() === $post->user_id, 403);

        $parameters = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('posts', 'slug')->ignore($post->id)],
            'lead' => ['nullable', 'string'],
            'author' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'photo' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'tags' => ['nullable', 'string'],
            'is_published' => ['sometimes', 'boolean'],
        ]);

        $post->title = $parameters['title'];
        $post->slug = $parameters['slug'];
        $post->lead = $parameters['lead'] ?? null;
        $post->author = $request->user()?->name ?? $parameters['author'];
        $post->content = $parameters['content'];
        $post->photo = $parameters['photo'] ?? null;
        $post->category = $parameters['category'];
        $post->tags = $parameters['tags'] ?? null;
        $post->is_published = $request->boolean('is_published');
        $post->save();

        return redirect()->route('posts.show', $post->slug)->with('success', 'Post został zaktualizowany.');
    }

    public function destroy(Request $request, string $slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();

        abort_unless(auth()->check() && auth()->id() === $post->user_id, 403);

        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Post został usunięty.');
    }

    public function storeComment(Request $request, string $slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();

        $commentData = $request->validate([
            'author' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'content' => ['required', 'string'],
        ]);

        $comment = new Comment($commentData);
        $post->comments()->save($comment);

        return redirect()
            ->route('posts.show', $post->slug)
            ->with('success', 'Komentarz został dodany.');
    }
}
