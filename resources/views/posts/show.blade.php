<x-layout>
    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Post Header -->
        <article class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
            <!-- Featured Image -->
            <div class="h-96 bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                <span class="text-9xl">{{ $post->photo ?? '📝' }}</span>
            </div>

            <!-- Post Content -->
            <div class="p-8">
                <!-- Meta Info -->
                <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-200">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center text-lg font-semibold">
                            {{ strtoupper(substr($post->author, 0, 2)) }}
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900">{{ $post->author }}</p>
                            <p class="text-sm text-gray-500">Opublikowano: {{ $post->created_at->format('d F Y') }}</p>
                        </div>
                    </div>
                    <div class="ml-auto flex gap-2">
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
                </div>

                <!-- Title -->
                <h1 class="text-4xl font-bold text-gray-900 mb-4">
                    {{ $post->title }}
                </h1>

                @if ($post->lead)
                    <!-- Lead -->
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                        {{ $post->lead }}
                    </p>
                @endif

                <!-- Content -->
                <div class="prose prose-lg max-w-none">
                    <p class="text-gray-700 mb-4 leading-relaxed whitespace-pre-line">
                        {!! $post->content !!}
                    </p>
                </div>

                <!-- Tags -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <p class="text-sm text-gray-600 mb-3">Tagi:</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($post->tags as $tag)
                            <span
                                class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-gray-200 cursor-pointer">
                                #{{ $tag }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <!-- Post extras -->
                <div class="mt-6 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl bg-gray-50 p-4 text-sm text-gray-700">
                        <p class="font-semibold text-gray-900">Kategoria</p>
                        <p class="mt-2">{{ \App\Models\Post::categories()[$post->category] ?? 'Inne' }}</p>
                    </div>
                    <div class="rounded-2xl bg-gray-50 p-4 text-sm text-gray-700">
                        <p class="font-semibold text-gray-900">Czas czytania</p>
                        <p class="mt-2">{{ $post->read_time }}</p>
                    </div>
                    <div class="rounded-2xl bg-gray-50 p-4 text-sm text-gray-700">
                        <p class="font-semibold text-gray-900">Link do wpisu</p>
                        <button id="copyLinkButton"
                            class="mt-2 inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700 transition-colors">
                            Skopiuj link
                        </button>
                        <p id="copyLinkMessage" class="mt-2 text-xs text-emerald-600 hidden">Skopiowano do schowka!</p>
                    </div>
                </div>

                <div class="mt-6 flex items-center gap-3 flex-wrap">
                    @foreach ($post->tags as $tag)
                        <a href="{{ route('posts.index', ['tag' => $tag]) }}"
                            class="rounded-full bg-gray-100 px-3 py-1 text-sm text-gray-700 hover:bg-gray-200">#{{ $tag }}</a>
                    @endforeach
                </div>

                <div class="mt-6 flex items-center gap-4">
                    <span class="text-sm text-gray-600">Udostępnij:</span>
                    <button class="text-blue-600 hover:text-blue-700">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                        </svg>
                    </button>
                    <button class="text-sky-500 hover:text-sky-600">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                        </svg>
                    </button>
                </div>
            </div>
        </article>

        <!-- Comments Section -->
        <section class="bg-white rounded-lg shadow-md p-8">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">
                        Komentarze ({{ $post->comments->count() }})
                    </h2>
                    <p class="text-sm text-gray-500">Podziel się swoją opinią lub zobacz dotychczasowe dyskusje.</p>
                </div>
                <a href="{{ route('posts.index') }}" class="text-indigo-600 hover:text-indigo-700 font-medium">&larr; Wróć do listy postów</a>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Comment Form -->
            <div class="mb-8 pb-8 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Dodaj komentarz</h3>
                <form class="space-y-4" method="POST" action="{{ route('posts.comments.store', $post->slug) }}">
                    @csrf

                    <!-- Name -->
                    <div>
                        <label for="author" class="block text-sm font-medium text-gray-700 mb-2">
                            Twoje imię *
                        </label>
                        <input type="text" id="author" name="author" value="{{ old('author') }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            placeholder="Jan Kowalski">
                        @error('author')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email *
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            placeholder="jan@example.com">
                        <p class="mt-1 text-sm text-gray-500">Email nie będzie publikowany</p>
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Comment Content -->
                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                            Komentarz *
                        </label>
                        <textarea id="content" name="content" required rows="5"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none"
                            placeholder="Podziel się swoimi przemyśleniami...">{{ old('content') }}</textarea>
                        @error('content')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                        <button type="submit"
                            class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-indigo-700 transition-colors">
                            Opublikuj komentarz
                        </button>
                        <p class="text-sm text-gray-500">* Pola wymagane</p>
                    </div>
                </form>
            </div>

            <!-- Comments List -->
            <div class="space-y-6">
                @forelse ($post->comments as $comment)
                    <div class="flex gap-4">
                        <div class="flex-shrink-0">
                            <div
                                class="w-12 h-12 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-semibold">
                                {{ strtoupper(substr($comment->author, 0, 2)) }}
                            </div>
                        </div>
                        <div class="flex-1">
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-semibold text-gray-900">{{ $comment->author }}</h4>
                                    <span class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-gray-700 leading-relaxed">
                                    {{ $comment->content }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-lg bg-gray-50 p-6 text-center text-gray-600">
                        Brak komentarzy — bądź pierwszy, który doda swoją opinię.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Related Posts -->
        @if ($relatedPosts->isNotEmpty())
            <section class="mt-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Powiązane artykuły</h2>
                <div class="grid gap-6 md:grid-cols-3">
                    @foreach ($relatedPosts as $item)
                        <a href="{{ route('posts.show', $item->slug) }}" class="group">
                            <article class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden">
                                <div class="h-32 bg-gradient-to-br from-green-500 to-teal-600 flex items-center justify-center">
                                    <span class="text-5xl">{{ $item->photo ?? '✍️' }}</span>
                                </div>
                                <div class="p-4">
                                    <h3 class="font-semibold text-gray-900 group-hover:text-indigo-600 line-clamp-2 mb-2">
                                        {{ $item->title }}
                                    </h3>
                                    <p class="text-sm text-gray-500">{{ $item->read_time }} · {{ $item->comments->count() }} komentarzy</p>
                                </div>
                            </article>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($popularPosts->isNotEmpty())
            <section class="mt-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Popularne posty</h2>
                <div class="grid gap-6 md:grid-cols-3">
                    @foreach ($popularPosts as $item)
                        <a href="{{ route('posts.show', $item->slug) }}" class="group">
                            <article class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 overflow-hidden">
                                <div class="h-32 bg-gradient-to-br from-pink-500 to-rose-600 flex items-center justify-center">
                                    <span class="text-5xl">{{ $item->photo ?? '⭐' }}</span>
                                </div>
                                <div class="p-4">
                                    <h3 class="font-semibold text-gray-900 group-hover:text-indigo-600 line-clamp-2 mb-2">
                                        {{ $item->title }}
                                    </h3>
                                    <p class="text-sm text-gray-500">{{ $item->comments_count }} komentarzy</p>
                                </div>
                            </article>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const copyButton = document.querySelector('#copyLinkButton');
            const copyMessage = document.querySelector('#copyLinkMessage');

            if (copyButton) {
                copyButton.addEventListener('click', async function () {
                    try {
                        await navigator.clipboard.writeText(window.location.href);
                        copyMessage.classList.remove('hidden');
                        setTimeout(() => copyMessage.classList.add('hidden'), 2000);
                    } catch (error) {
                        console.error(error);
                    }
                });
            }
        });
    </script>
</x-layout>
