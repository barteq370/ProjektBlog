<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>

            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900">Twoje posty</h3>
                            <p class="text-sm text-gray-500">Lista wpisów utworzonych z tego konta.</p>
                        </div>
                        <a href="{{ route('posts.create') }}" class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700 transition-colors">
                            Dodaj nowy post
                        </a>
                    </div>

                    @if ($posts->isEmpty())
                        <div class="rounded-lg border border-dashed border-gray-300 bg-gray-50 p-6 text-gray-600">
                            Nie masz jeszcze żadnych postów. Dodaj pierwszy wpis, aby zobaczyć go tutaj.
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($posts as $post)
                                <div class="rounded-2xl border border-gray-200 p-4 hover:border-indigo-300 transition-colors">
                                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                        <div>
                                            <a href="{{ route('posts.show', $post->slug) }}" class="text-lg font-semibold text-gray-900 hover:text-indigo-600">
                                                {{ $post->title }}
                                            </a>
                                            <p class="text-sm text-gray-500 mt-1">{{ $post->created_at->format('j F Y, H:i') }}</p>
                                        </div>
                                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $post->is_published ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                                            {{ $post->is_published ? 'Opublikowany' : 'Szkic' }}
                                        </span>
                                    </div>
                                    <p class="mt-3 text-sm text-gray-600 line-clamp-2">{{ $post->lead ?? \Illuminate\Support\Str::limit(strip_tags($post->content), 120) }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $posts->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
