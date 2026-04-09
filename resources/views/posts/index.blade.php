<x-layout>
    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Najnowsze Posty</h2>
            <p class="mt-2 text-gray-600">Odkryj najnowsze artykuły z świata programowania</p>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <!-- Filters/Search Bar -->
        <form method="GET" action="{{ route('posts.index') }}" class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center">
            <div class="flex-1">
                <label for="q" class="sr-only">Szukaj postów</label>
                <input id="q" name="q" type="text" placeholder="Szukaj postów..."
                    value="{{ old('q', $searchQuery) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            </div>

            <div class="flex-1 sm:max-w-xs">
                <label for="category" class="sr-only">Kategoria</label>
                <select id="category" name="category"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    @foreach ($categories as $key => $label)
                        <option value="{{ $key }}" @selected($selectedCategory === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit"
                class="inline-flex items-center justify-center px-5 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 transition-colors">
                Filtruj
            </button>
        </form>

        @if ($featuredPosts->isNotEmpty())
            <section class="mb-8 rounded-3xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between mb-4">
                    <div>
                        <p class="text-sm text-indigo-600 font-semibold">Propozycje na dziś</p>
                        <h3 class="text-2xl font-bold text-gray-900">Najbardziej angażujące posty</h3>
                    </div>
                    <p class="text-sm text-gray-500">Posty z największą liczbą komentarzy</p>
                </div>
                <div class="grid gap-4 md:grid-cols-3">
                    @foreach ($featuredPosts as $post)
                        <article class="rounded-3xl border border-gray-100 bg-gray-50 p-5 hover:border-indigo-300 transition-colors">
                            <div class="mb-4 text-4xl">{{ $post->photo ?? '📝' }}</div>
                            <a href="{{ route('posts.show', $post->slug) }}" class="text-lg font-semibold text-gray-900 hover:text-indigo-600">
                                {{ $post->title }}
                            </a>
                            <p class="mt-3 text-sm text-gray-600">{{ $post->excerpt }}</p>
                            <div class="mt-4 flex items-center justify-between text-xs text-gray-500">
                                <span>{{ $post->comments_count }} komentarzy</span>
                                <span>{{ $post->read_time }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <p class="text-sm text-gray-500 mb-4">
            Wyświetlono {{ $posts->count() }} postów{{ $searchQuery ? ' dopasowanych do "' . $searchQuery . '"' : '' }}.
        </p>

        <!-- Posts Grid -->
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">

            @forelse ($posts as $post)
                <a href="{{ route('posts.show', $post->slug) }}" class="block bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden group">
                    <div class="h-48 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                        <span class="text-6xl">{{ $post->photo ?? '📝' }}</span>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            @if ($post->is_published)
                                <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                                    Opublikowany
                                </span>
                            @else
                                <span class="px-3 py-1 bg-gray-100 text-gray-800 text-xs font-semibold rounded-full">
                                    Szkic
                                </span>
                            @endif
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-indigo-600">
                            {{ $post->title }}
                        </h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3">
                            {{ $post->lead ?? Str::limit(strip_tags($post->content), 150) }}
                        </p>
                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <div class="flex items-center gap-2">
                                <div
                                    class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center text-sm font-semibold">
                                    {{ strtoupper(substr($post->author, 0, 2)) }}
                                </div>
                                <span class="text-sm text-gray-700 font-medium">{{ $post->author }}</span>
                            </div>
                            <span class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-lg">Brak postów do wyświetlenia.</p>
                    <a href="/posts/create" class="text-indigo-600 hover:text-indigo-700 font-medium mt-2 inline-block">
                        Dodaj pierwszy post
                    </a>
                </div>
            @endforelse

        </div>

        <div class="mt-8 flex items-center justify-between text-sm text-gray-600">
            <p>Wyświetlono {{ $posts->total() }} postów.</p>
            {{ $posts->links() }}
        </div>
    </main>
</x-layout>
