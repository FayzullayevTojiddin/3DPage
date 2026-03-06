@extends('layouts.app')

@section('title', 'Bloglar')

@section('content')

{{-- Header --}}
<section class="pt-32 pb-12 border-b border-surface-200 dark:border-surface-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-medium text-primary-600 dark:text-primary-400 mb-3 uppercase tracking-widest">Jurnal</p>
        <h1 class="text-4xl sm:text-5xl font-bold tracking-tight">Maqolalar va yangiliklar</h1>
        <p class="mt-4 text-lg text-surface-500 dark:text-surface-400 max-w-2xl">3D vizualizatsiya, arxitektura va dizayn sohasidagi so'nggi maqolalar.</p>
    </div>
</section>

{{-- Category filter --}}
@if($categories->count())
<section class="sticky top-16 z-30 bg-white/80 dark:bg-surface-950/80 glass border-b border-surface-200/60 dark:border-surface-800/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 py-3 overflow-x-auto no-scrollbar">
            <a href="{{ route('blog.index') }}"
               class="flex-shrink-0 px-4 py-1.5 text-sm font-medium rounded-lg transition-all duration-200
                      {{ !request('category') ? 'bg-primary-600 text-white shadow-sm' : 'text-surface-600 dark:text-surface-400 hover:bg-surface-100 dark:hover:bg-surface-800' }}">
                Barchasi
            </a>
            @foreach($categories as $category)
                <a href="{{ route('blog.index', ['category' => $category->id]) }}"
                   class="flex-shrink-0 px-4 py-1.5 text-sm font-medium rounded-lg transition-all duration-200
                          {{ request('category') == $category->id ? 'bg-primary-600 text-white shadow-sm' : 'text-surface-600 dark:text-surface-400 hover:bg-surface-100 dark:hover:bg-surface-800' }}">
                    {{ $category->title }}
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Posts grid --}}
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 stagger-children">
            @forelse($posts as $post)
                <a href="{{ route('blog.show', $post) }}" class="group tilt-card card-hover block rounded-2xl bg-white dark:bg-surface-900 border border-surface-200 dark:border-surface-800 overflow-hidden surface-elevated">
                    <div class="aspect-[16/10] overflow-hidden bg-surface-100 dark:bg-surface-800">
                        @if($post->image)
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <svg class="w-12 h-12 text-surface-300 dark:text-surface-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-3 mb-3">
                            @if($post->category)
                                <span class="px-2.5 py-0.5 text-xs font-semibold text-primary-700 dark:text-primary-300 bg-primary-50 dark:bg-primary-950/50 rounded-md">{{ $post->category->title }}</span>
                            @endif
                            <span class="text-xs text-surface-400">{{ $post->created_at->format('d.m.Y') }}</span>
                        </div>
                        <h3 class="text-lg font-semibold mb-2 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors duration-200 line-clamp-2">{{ $post->title }}</h3>
                        <p class="text-sm text-surface-500 dark:text-surface-400 line-clamp-2">{{ $post->short_description }}</p>
                    </div>
                </a>
            @empty
                <div class="col-span-3 text-center py-20">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-surface-100 dark:bg-surface-800 flex items-center justify-center">
                        <svg class="w-8 h-8 text-surface-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5M6 7.5h3v3H6v-3z"/></svg>
                    </div>
                    <p class="text-surface-500 dark:text-surface-400 font-medium">Hozircha maqolalar mavjud emas</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($posts->hasPages())
            <div class="mt-12 flex justify-center">
                {{ $posts->links('vendor.pagination.tailwind') }}
            </div>
        @endif
    </div>
</section>

@endsection

@push('styles')
<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endpush
