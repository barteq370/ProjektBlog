<x-layout>
    @php $isEdit = isset($post); @endphp

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-xl shadow-md p-8">
            <h1 class="text-3xl font-bold mb-6">{{ $isEdit ? 'Edytuj post' : 'Dodaj nowy post' }}</h1>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-6 mb-6">
                    <h2 class="font-semibold mb-3">Wystąpiły błędy</h2>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ $isEdit ? route('posts.update', $post->slug) : route('posts.store') }}" class="space-y-6">
                @csrf
                @if ($isEdit)
                    @method('PATCH')
                @endif

                <div class="grid gap-6 lg:grid-cols-2">
                    <div class="space-y-2">
                        <label for="title" class="font-medium text-gray-700">Tytuł</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $post->title ?? '') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        @error('title')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="slug" class="font-medium text-gray-700">Przyjazny adres</label>
                        <input id="slug" type="text" name="slug" value="{{ old('slug', $post->slug ?? '') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <p class="text-xs text-gray-500">Użyj małych liter i myślników, np. "nowy-post".</p>
                        @error('slug')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-6 lg:grid-cols-2">
                    <div class="space-y-2">
                        <label for="author" class="font-medium text-gray-700">Autor</label>
                        <input id="author" type="text" name="author" value="{{ old('author', $post->author ?? auth()->user()?->name ?? '') }}"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            @auth readonly @endauth>
                        @error('author')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="category" class="font-medium text-gray-700">Kategoria</label>
                        <select id="category" name="category"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @foreach ($categories as $key => $label)
                                @if ($key !== 'all')
                                    <option value="{{ $key }}" @selected(old('category', $post->category ?? '') === $key)>{{ $label }}</option>
                                @endif
                            @endforeach
                        </select>
                        @error('category')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="lead" class="font-medium text-gray-700">Zajawka</label>
                    <textarea id="lead" name="lead" rows="3"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('lead', $post->lead ?? '') }}</textarea>
                    @error('lead')
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="content" class="font-medium text-gray-700">Treść</label>
                    <textarea id="content" name="content" rows="10"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('content', $post->content ?? '') }}</textarea>
                    @error('content')
                        <p class="text-red-600 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-6 lg:grid-cols-2">
                    <div class="space-y-2">
                        <label for="tags" class="font-medium text-gray-700">Tagi</label>
                        <input id="tags" type="text" name="tags" value="{{ old('tags', isset($post) ? implode(', ', $post->tags) : '') }}"
                            placeholder="laravel, php, copilot"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <p class="text-xs text-gray-500">Oddzielaj przecinkami, np. laravel, php, tutorial.</p>
                        @error('tags')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="photo" class="font-medium text-gray-700">Ikona / grafika</label>
                        <input id="photo" type="text" name="photo" value="{{ old('photo', $post->photo ?? '') }}"
                            placeholder="📝 lub https://..."
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        @error('photo')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <label class="inline-flex items-center gap-2 text-gray-700">
                        <input type="checkbox" name="is_published" value="1" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                            @checked(old('is_published', $post->is_published ?? true))>
                        <span>Opublikuj od razu</span>
                    </label>

                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-6 py-3 text-white shadow-sm hover:bg-indigo-700 transition-colors">
                        {{ $isEdit ? 'Zapisz zmiany' : 'Dodaj post' }}
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const titleInput = document.querySelector('#title');
            const slugInput = document.querySelector('#slug');

            if (titleInput && slugInput) {
                titleInput.addEventListener('input', function () {
                    const slugValue = this.value
                        .trim()
                        .toLowerCase()
                        .replace(/[^a-z0-9-]+/g, '-')
                        .replace(/^-+|-+$/g, '');

                    if (! slugInput.value) {
                        slugInput.value = slugValue;
                    }
                });
            }
        });
    </script>
</x-layout>
