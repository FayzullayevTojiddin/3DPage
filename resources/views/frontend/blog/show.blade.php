@extends('layouts.app')

@section('title', $post->title)

@section('content')

{{-- Header --}}
<section class="pt-32 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm mb-8">
            <a href="{{ route('home') }}" class="text-surface-400 hover:text-surface-600 dark:hover:text-surface-300 transition-colors duration-200">Bosh sahifa</a>
            <svg class="w-4 h-4 text-surface-300 dark:text-surface-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            <a href="{{ route('blog.index') }}" class="text-surface-400 hover:text-surface-600 dark:hover:text-surface-300 transition-colors duration-200">Jurnal</a>
            <svg class="w-4 h-4 text-surface-300 dark:text-surface-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            <span class="text-surface-600 dark:text-surface-300 truncate max-w-[200px]">{{ $post->title }}</span>
        </nav>

        {{-- Meta --}}
        <div class="flex items-center gap-3 mb-6">
            @if($post->category)
                <span class="px-3 py-1 text-xs font-semibold text-primary-700 dark:text-primary-300 bg-primary-50 dark:bg-primary-950/50 rounded-lg">{{ $post->category->title }}</span>
            @endif
            <span class="text-sm text-surface-400">{{ $post->created_at->format('d F, Y') }}</span>
        </div>

        <h1 class="text-4xl sm:text-5xl font-bold tracking-tight leading-tight max-w-4xl">{{ $post->title }}</h1>

        @if($post->short_description)
            <p class="mt-6 text-xl text-surface-500 dark:text-surface-400 leading-relaxed max-w-3xl">{{ $post->short_description }}</p>
        @endif
    </div>
</section>

{{-- Cover image --}}
@if($post->image)
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-12">
    <div class="rounded-2xl overflow-hidden shadow-xl">
        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full aspect-[21/9] object-cover">
    </div>
</div>
@endif

{{-- Content + Sidebar gallery (YouTube-like layout) --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16"
     x-data="galleryLightbox({{ json_encode(($post->photos && count($post->photos)) ? collect($post->photos)->map(fn($p) => asset('storage/' . $p))->values() : []) }})">
    <div class="flex flex-col lg:flex-row gap-8">

        {{-- Left: Main content --}}
        <article class="flex-1 min-w-0 lg:max-w-[65%]">
            <div class="prose prose-lg dark:prose-invert max-w-none
                        prose-headings:font-bold prose-headings:tracking-tight
                        prose-a:text-primary-600 dark:prose-a:text-primary-400 prose-a:no-underline hover:prose-a:underline
                        prose-img:rounded-xl prose-img:shadow-md">
                {!! $post->description !!}
            </div>
        </article>

        {{-- Right: Gallery sidebar --}}
        @if($post->photos && count($post->photos))
        <aside class="lg:w-[320px] xl:w-[360px] flex-shrink-0">
            <div class="lg:sticky lg:top-24">
                <h3 class="text-sm font-semibold text-surface-500 dark:text-surface-400 uppercase tracking-widest mb-4">Rasmlar</h3>
                <div class="flex flex-col gap-3">
                    @foreach($post->photos as $index => $photo)
                        <button @click="open({{ $index }})" class="group block rounded-xl overflow-hidden bg-surface-100 dark:bg-surface-800 surface-elevated text-left cursor-pointer">
                            <div class="aspect-[16/10] overflow-hidden relative">
                                <img src="{{ asset('storage/' . $photo) }}" alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors duration-300 flex items-center justify-center">
                                    <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300 drop-shadow-lg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15"/></svg>
                                </div>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>
        </aside>
        @endif

    </div>

    {{-- Lightbox Modal --}}
    <template x-teleport="body">
        <div x-show="isOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-[9999] flex items-center justify-center" style="display:none" @keydown.escape.window="close()" @keydown.arrow-right.window="next()" @keydown.arrow-left.window="prev()">

            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-black/90 backdrop-blur-sm" @click="close()"></div>

            {{-- Close button --}}
            <button @click="close()" class="absolute top-5 right-5 z-10 w-11 h-11 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white transition-colors duration-200 cursor-pointer">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            {{-- Counter --}}
            <div class="absolute top-6 left-1/2 -translate-x-1/2 z-10 text-white/70 text-sm font-medium">
                <span x-text="current + 1"></span> / <span x-text="images.length"></span>
            </div>

            {{-- Previous button --}}
            <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 z-10 w-12 h-12 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white transition-colors duration-200 cursor-pointer">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
            </button>

            {{-- Next button --}}
            <button @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 z-10 w-12 h-12 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 text-white transition-colors duration-200 cursor-pointer">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            </button>

            {{-- Image --}}
            <div class="relative z-[1] max-w-[90vw] max-h-[85vh] flex items-center justify-center" @click.stop>
                <img :src="images[current]" class="max-w-full max-h-[85vh] object-contain rounded-lg shadow-2xl" x-transition>
            </div>

        </div>
    </template>
</div>

{{-- Related posts --}}
@if($relatedPosts->count())
<section class="py-16 border-t border-surface-200 dark:border-surface-800 bg-surface-50/50 dark:bg-surface-900/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold mb-8">O'xshash maqolalar</h2>
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($relatedPosts as $related)
                <a href="{{ route('blog.show', $related) }}" class="group tilt-card card-hover block rounded-2xl bg-white dark:bg-surface-900 border border-surface-200 dark:border-surface-800 overflow-hidden surface-elevated">
                    <div class="aspect-[16/10] overflow-hidden bg-surface-100 dark:bg-surface-800">
                        @if($related->image)
                            <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <svg class="w-10 h-10 text-surface-300 dark:text-surface-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="font-semibold group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors duration-200 line-clamp-2">{{ $related->title }}</h3>
                        <span class="mt-2 block text-xs text-surface-400">{{ $related->created_at->format('d.m.Y') }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tailwindcss/typography@0.5.x/dist/typography.min.css">
<style>
    .dark .prose { color: #e6e3dd; }
    .dark .prose strong { color: #f3f1ee; }
    .dark .prose h1, .dark .prose h2, .dark .prose h3, .dark .prose h4 { color: #faf9f7; }
    .dark .prose a { color: #6e93c0; }
    .dark .prose blockquote { color: #ada69b; border-left-color: #4a4540; }
    .dark .prose code { color: #f3f1ee; }
    .dark .prose li::marker { color: #7c7268; }
    .dark .prose ol > li::marker { color: #7c7268; }
    .dark .prose hr { border-color: #4a4540; }
    .dark .prose th { color: #f3f1ee; }
</style>
@endpush

@push('scripts')
<script>
function galleryLightbox(images) {
    return {
        images: images,
        current: 0,
        isOpen: false,
        open(index) {
            this.current = index;
            this.isOpen = true;
            document.body.style.overflow = 'hidden';
        },
        close() {
            this.isOpen = false;
            document.body.style.overflow = '';
        },
        next() {
            this.current = (this.current + 1) % this.images.length;
        },
        prev() {
            this.current = (this.current - 1 + this.images.length) % this.images.length;
        }
    }
}
</script>
@endpush
