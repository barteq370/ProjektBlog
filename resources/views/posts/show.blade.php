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
                @auth
                    @if (auth()->id() === $post->user_id)
                        <div class="mt-4 flex flex-wrap gap-3">
                            <a href="{{ route('posts.edit', $post->slug) }}"
                                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                Edytuj post
                            </a>
                            <form action="{{ route('posts.destroy', $post->slug) }}" method="POST"
                                onsubmit="return confirm('Na pewno chcesz usunąć ten post?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 transition-colors">
                                    Usuń post
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth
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
                        <a href="{{ route('posts.show', $post->slug) }}" target="_blank" rel="noopener" class="block mt-2 text-sm text-indigo-600 hover:text-indigo-800 break-all">
                            {{ route('posts.show', $post->slug) }}
                        </a>
                        <button id="copyLinkButton"
                            class="mt-3 inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700 transition-colors">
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
                    <button onclick="shareOnFacebook()" class="text-blue-600 hover:text-blue-700 transition-colors" title="Udostępnij na Facebooku">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                        </svg>
                    </button>
                    <button onclick="shareOnTwitter()" class="text-sky-500 hover:text-sky-600 transition-colors" title="Udostępnij na Twitterze">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                        </svg>
                    </button>
                    <button onclick="shareOnLinkedIn()" class="text-blue-700 hover:text-blue-800 transition-colors" title="Udostępnij na LinkedIn">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                        </svg>
                    </button>
                    <button onclick="shareOnWhatsApp()" class="text-green-600 hover:text-green-700 transition-colors" title="Udostępnij na WhatsApp">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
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
        const postUrl = @json(route('posts.show', $post->slug));

        function shareOnFacebook() {
            const shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(postUrl)}`;
            window.open(shareUrl, '_blank', 'width=600,height=400,scrollbars=yes,resizable=yes,status=yes,location=yes,toolbar=yes,menubar=yes');
        }

        function shareOnTwitter() {
            const text = `Check out this post: ${document.title}`;
            const shareUrl = `https://twitter.com/intent/tweet?url=${encodeURIComponent(postUrl)}&text=${encodeURIComponent(text)}`;
            window.open(shareUrl, '_blank', 'width=600,height=400,scrollbars=yes,resizable=yes,status=yes,location=yes,toolbar=yes,menubar=yes');
        }

        function shareOnLinkedIn() {
            const shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(postUrl)}`;
            window.open(shareUrl, '_blank', 'width=600,height=400,scrollbars=yes,resizable=yes,status=yes,location=yes,toolbar=yes,menubar=yes');
        }

        function shareOnWhatsApp() {
            const text = `Check out this post: ${document.title} ${postUrl}`;
            const shareUrl = `https://api.whatsapp.com/send?text=${encodeURIComponent(text)}`;
            window.open(shareUrl, '_blank');
        }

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
