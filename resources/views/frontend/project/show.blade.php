@extends('layouts.app')

@section('title', $project->title)

@section('content')

{{-- Header --}}
<section class="pt-32 pb-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm mb-8">
            <a href="{{ route('home') }}" class="text-surface-400 hover:text-surface-600 dark:hover:text-surface-300 transition-colors duration-200">Bosh sahifa</a>
            <svg class="w-4 h-4 text-surface-300 dark:text-surface-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            <a href="{{ route('projects.index') }}" class="text-surface-400 hover:text-surface-600 dark:hover:text-surface-300 transition-colors duration-200">Portfolio</a>
            <svg class="w-4 h-4 text-surface-300 dark:text-surface-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
            <span class="text-surface-600 dark:text-surface-300 truncate max-w-[200px]">{{ $project->title }}</span>
        </nav>

        <div class="flex items-center gap-3 mb-4">
            <span class="text-sm text-surface-400">{{ $project->created_at->format('d F, Y') }}</span>
        </div>

        <h1 class="text-4xl sm:text-5xl font-bold tracking-tight leading-tight">{{ $project->title }}</h1>

        @if($project->short_description)
            <p class="mt-6 text-xl text-surface-500 dark:text-surface-400 leading-relaxed">{{ $project->short_description }}</p>
        @endif
    </div>
</section>

{{-- Image --}}
@if($project->image)
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mb-12">
    <div class="rounded-2xl overflow-hidden shadow-xl">
        <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full aspect-[2/1] object-cover">
    </div>
</div>
@endif

{{-- Content --}}
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-16"
         x-data="galleryLightbox({{ json_encode(($project->photos && count($project->photos)) ? collect($project->photos)->map(fn($p) => asset('storage/' . $p))->values() : []) }})">
    <div class="prose prose-lg dark:prose-invert max-w-none
                prose-headings:font-bold prose-headings:tracking-tight
                prose-a:text-primary-600 dark:prose-a:text-primary-400
                prose-img:rounded-xl prose-img:shadow-md">
        {!! $project->description !!}
    </div>

    {{-- Photos --}}
    @if($project->photos && count($project->photos))
        <div class="mt-12 pt-12 border-t border-surface-200 dark:border-surface-800">
            <h3 class="text-xl font-bold mb-6">Qo'shimcha renderlar</h3>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($project->photos as $index => $photo)
                    <button @click="open({{ $index }})" class="group rounded-xl overflow-hidden aspect-[4/3] bg-surface-100 dark:bg-surface-800 cursor-pointer relative">
                        <img src="{{ asset('storage/' . $photo) }}" alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors duration-300 flex items-center justify-center">
                            <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300 drop-shadow-lg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15"/></svg>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>
    @endif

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

    {{-- Back --}}
    <div class="mt-12 pt-8 border-t border-surface-200 dark:border-surface-800">
        <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-surface-500 hover:text-primary-600 dark:hover:text-primary-400 transition-colors duration-200">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Barcha ishlar
        </a>
    </div>
</article>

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
