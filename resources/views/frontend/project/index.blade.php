@extends('layouts.app')

@section('title', 'Loyihalar')

@section('content')

{{-- Header --}}
<section class="pt-32 pb-12 border-b border-surface-200 dark:border-surface-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-medium text-primary-600 dark:text-primary-400 mb-3 uppercase tracking-widest">Portfolio</p>
        <h1 class="text-4xl sm:text-5xl font-bold tracking-tight">Portfolio</h1>
        <p class="mt-4 text-lg text-surface-500 dark:text-surface-400 max-w-2xl">Arxitekturaviy vizualizatsiya va 3D dizayn loyihalarimiz bilan tanishing.</p>
    </div>
</section>

{{-- Projects grid --}}
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 stagger-children">
            @forelse($projects as $project)
                <a href="{{ route('projects.show', $project) }}" class="group tilt-card card-hover block rounded-2xl bg-white dark:bg-surface-900 border border-surface-200 dark:border-surface-800 overflow-hidden surface-elevated">
                    <div class="aspect-[16/10] overflow-hidden bg-surface-100 dark:bg-surface-800 relative">
                        @if($project->image)
                            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <svg class="w-12 h-12 text-surface-300 dark:text-surface-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                            </div>
                        @endif
                        {{-- Hover overlay --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-5">
                            <span class="text-white text-sm font-medium flex items-center gap-1.5">
                                Batafsil ko'rish
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                            </span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-2 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors duration-200">{{ $project->title }}</h3>
                        <p class="text-sm text-surface-500 dark:text-surface-400 line-clamp-2">{{ $project->short_description }}</p>
                        <span class="mt-3 block text-xs text-surface-400">{{ $project->created_at->format('d.m.Y') }}</span>
                    </div>
                </a>
            @empty
                <div class="col-span-3 text-center py-20">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-surface-100 dark:bg-surface-800 flex items-center justify-center">
                        <svg class="w-8 h-8 text-surface-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6z"/></svg>
                    </div>
                    <p class="text-surface-500 dark:text-surface-400 font-medium">Hozircha portfolio ishlari mavjud emas</p>
                </div>
            @endforelse
        </div>

        @if($projects->hasPages())
            <div class="mt-12 flex justify-center">
                {{ $projects->links('vendor.pagination.tailwind') }}
            </div>
        @endif
    </div>
</section>

@endsection
