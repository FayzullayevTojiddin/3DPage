@extends('layouts.app')

@section('title', 'Bosh sahifa')

@section('content')

{{-- Hero --}}
<section class="relative min-h-screen flex items-center justify-center overflow-hidden" data-parallax-container>
    {{-- Background gradient — architectural warm/cool --}}
    <div class="absolute inset-0 bg-gradient-to-b from-primary-50/40 via-surface-50 to-white dark:from-primary-950/30 dark:via-surface-950 dark:to-surface-950"></div>

    {{-- Blueprint grid --}}
    <div class="absolute inset-0 blueprint-grid"></div>

    {{-- Decorative geometric shapes (parallax on mouse) --}}
    <div data-parallax="1.5" class="absolute top-1/4 left-[15%] w-80 h-80 border border-primary-300/20 dark:border-primary-600/10 rounded-full transition-transform duration-500 ease-out"></div>
    <div data-parallax="-1" class="absolute bottom-1/4 right-[15%] w-64 h-64 border border-primary-400/15 dark:border-primary-500/10 rotate-45 transition-transform duration-500 ease-out"></div>
    <div data-parallax="0.5" class="absolute top-1/3 right-[25%] w-40 h-40 border border-primary-300/10 dark:border-primary-600/5 rounded-full transition-transform duration-500 ease-out"></div>

    {{-- Subtle ambient glow --}}
    <div class="absolute top-1/3 left-1/3 w-96 h-96 bg-primary-400/8 dark:bg-primary-600/5 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-32 pb-20 text-center">
        {{-- Badge --}}
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/60 dark:bg-surface-900/60 border border-surface-200 dark:border-surface-800 glass mb-8 animate-fade-in">
            <span class="w-1.5 h-1.5 rounded-full bg-primary-500 animate-pulse"></span>
            <span class="text-sm font-medium text-primary-700 dark:text-primary-300 tracking-wide uppercase" style="font-size: 11px; letter-spacing: 0.1em">Yangi vizualizatsiya loyihalari qabul qilinmoqda</span>
        </div>

        {{-- Heading --}}
        <h1 class="text-5xl sm:text-6xl lg:text-7xl font-bold tracking-tighter leading-[1.05] mb-6 animate-slide-up">
            G'oyadan<br>
            <span class="gradient-text">fotorealistik tasvirga.</span>
        </h1>

        <p class="text-lg sm:text-xl text-surface-500 dark:text-surface-400 max-w-2xl mx-auto mb-10 animate-slide-up" style="animation-delay: 0.1s">
            Arxitekturaviy vizualizatsiya va 3D dizayn studiyasi. Loyihangizni qurilishdan oldin jonli ko'ring.
        </p>

        {{-- CTA buttons --}}
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 animate-slide-up" style="animation-delay: 0.2s">
            <a href="{{ route('projects.index') }}"
               class="magnetic btn-press group inline-flex items-center gap-2 px-7 py-3.5 bg-primary-700 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-xl shadow-lg shadow-primary-700/20 hover:shadow-xl hover:shadow-primary-700/25 transition-all duration-250">
                Portfolioni ko'rish
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                </svg>
            </a>
            <a href="{{ route('contact') }}"
               class="btn-press inline-flex items-center gap-2 px-7 py-3.5 bg-white/70 dark:bg-surface-800/70 hover:bg-white dark:hover:bg-surface-700 border border-surface-200 dark:border-surface-700 font-medium rounded-xl glass transition-all duration-250">
                Bog'lanish
            </a>
        </div>

        {{-- Stats --}}
        <div class="mt-20 grid grid-cols-2 sm:grid-cols-4 gap-0 max-w-3xl mx-auto animate-slide-up" style="animation-delay: 0.3s">
            @foreach([['50', '+', 'Vizualizatsiyalar'], ['30', '+', 'Mijozlar'], ['10', '+', 'Yillik tajriba'], ['99', '%', 'Mamnuniyat']] as $i => $stat)
                <div class="text-center py-4 {{ $i > 0 ? 'border-l border-surface-200 dark:border-surface-800' : '' }}">
                    <div class="text-3xl sm:text-4xl font-bold gradient-text tracking-tight">
                        <span data-count="{{ $stat[0] }}">0</span>{{ $stat[1] }}
                    </div>
                    <div class="mt-1 text-xs uppercase tracking-widest text-surface-400 dark:text-surface-500">{{ $stat[2] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Latest Posts --}}
<section class="py-24 bg-surface-50/50 dark:bg-surface-900/30 blueprint-grid">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12 reveal">
            <div>
                <p class="text-xs font-medium text-primary-600 dark:text-primary-400 mb-3 uppercase tracking-widest">Jurnal</p>
                <h2 class="text-3xl sm:text-4xl font-bold tracking-tighter">So'nggi maqolalar</h2>
            </div>
            <a href="{{ route('blog.index') }}" class="hidden sm:inline-flex items-center gap-1.5 text-sm font-semibold text-primary-600 dark:text-primary-400 hover:text-primary-500 transition-colors duration-200">
                Barchasi
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-6 stagger-children">
            @forelse($latestPosts as $post)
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
                        @if($post->category)
                            <span class="inline-block px-2.5 py-0.5 text-xs font-semibold text-primary-700 dark:text-primary-300 bg-primary-50 dark:bg-primary-950/50 rounded-md mb-3">{{ $post->category->title }}</span>
                        @endif
                        <h3 class="text-lg font-semibold mb-2 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors duration-200 line-clamp-2">{{ $post->title }}</h3>
                        <p class="text-sm text-surface-500 dark:text-surface-400 line-clamp-2">{{ $post->short_description }}</p>
                        <div class="mt-4 flex items-center gap-1.5 text-sm font-medium text-primary-600 dark:text-primary-400">
                            O'qish
                            <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-3 text-center py-16">
                    <p class="text-surface-400">Hozircha maqolalar mavjud emas</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8 text-center sm:hidden">
            <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary-600 dark:text-primary-400">
                Barcha maqolalar
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
    </div>
</section>

{{-- Projects --}}
<section class="py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12 reveal">
            <div>
                <p class="text-xs font-medium text-primary-600 dark:text-primary-400 mb-3 uppercase tracking-widest">Portfolio</p>
                <h2 class="text-3xl sm:text-4xl font-bold tracking-tighter">So'nggi ishlarimiz</h2>
            </div>
            <a href="{{ route('projects.index') }}" class="hidden sm:inline-flex items-center gap-1.5 text-sm font-semibold text-primary-600 dark:text-primary-400 hover:text-primary-500 transition-colors duration-200">
                Barchasi
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-6 stagger-children">
            @forelse($latestProjects as $project)
                <a href="{{ route('projects.show', $project) }}" class="group tilt-card card-hover block rounded-2xl bg-white dark:bg-surface-900 border border-surface-200 dark:border-surface-800 overflow-hidden surface-elevated">
                    <div class="aspect-[16/10] overflow-hidden bg-surface-100 dark:bg-surface-800">
                        @if($project->image)
                            <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <svg class="w-12 h-12 text-surface-300 dark:text-surface-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-semibold mb-2 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors duration-200">{{ $project->title }}</h3>
                        <p class="text-sm text-surface-500 dark:text-surface-400 line-clamp-2">{{ $project->short_description }}</p>
                        <div class="mt-4 flex items-center gap-1.5 text-sm font-medium text-primary-600 dark:text-primary-400">
                            Batafsil
                            <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-3 text-center py-16">
                    <p class="text-surface-400">Hozircha portfolio ishlari mavjud emas</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- About preview --}}
<section class="py-24 bg-surface-50/50 dark:bg-surface-900/30 blueprint-grid">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="reveal">
                <p class="text-xs font-medium text-primary-600 dark:text-primary-400 mb-3 uppercase tracking-widest">Biz haqimizda</p>
                <h2 class="text-3xl sm:text-4xl font-bold tracking-tighter mb-6">Makon yaratuvchilari,<br>vizual hikoyachilar.</h2>
                <p class="text-surface-500 dark:text-surface-400 text-lg leading-relaxed mb-8">
                    Ko'p yillik tajriba va zamonaviy 3D texnologiyalar bilan har bir loyihani fotorealistik darajada vizuallashtramiz. G'oyangiz — bizning ilhomimiz.
                </p>

                <div class="space-y-4 mb-8">
                    @foreach(['Fotorealistik arxitekturaviy vizualizatsiya', "3ds Max, V-Ray, Corona, Unreal Engine", "O'z vaqtida va sifatli topshirish", "VR va 360° panoramalar"] as $item)
                        <div class="flex items-center gap-3">
                            <div class="w-5 h-5 rounded-full bg-primary-100 dark:bg-primary-900/50 flex items-center justify-center flex-shrink-0">
                                <svg class="w-3 h-3 text-primary-600 dark:text-primary-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            </div>
                            <span class="text-surface-600 dark:text-surface-300">{{ $item }}</span>
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primary-600 dark:text-primary-400 hover:text-primary-500 transition-colors duration-200">
                    Batafsil ma'lumot
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-2 gap-4 stagger-children">
                @foreach([['50', '+', 'Vizualizatsiyalar', 'from-primary-600 to-primary-400'], ['30', '+', 'Doimiy mijozlar', 'from-primary-500 to-[#5a9ea8]'], ['10', '+', 'Yillik tajriba', 'from-[#5a9ea8] to-primary-400'], ['8', '', '3D mutaxassislar', 'from-primary-700 to-primary-500']] as $i => $card)
                    <div class="group tilt-card card-hover rounded-2xl p-6 bg-white dark:bg-surface-900 border border-surface-200 dark:border-surface-800 surface-elevated {{ $i % 2 !== 0 ? 'mt-8' : '' }}">
                        <div class="text-4xl font-bold bg-gradient-to-r {{ $card[3] }} bg-clip-text text-transparent tracking-tight">
                            <span data-count="{{ $card[0] }}">0</span>{{ $card[1] }}
                        </div>
                        <p class="mt-2 text-sm text-surface-500 dark:text-surface-400">{{ $card[2] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Contact CTA --}}
<section class="py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-primary-800 via-primary-700 to-primary-900 p-12 sm:p-16 text-center reveal">
            {{-- Architectural decorative lines --}}
            <div class="absolute top-0 right-0 w-64 h-64 border border-white/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 border border-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
            <div class="absolute inset-0" style="background-image: linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px); background-size: 40px 40px;"></div>

            <div class="relative">
                <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4 tracking-tight">Loyihangizni vizuallashtramiz</h2>
                <p class="text-primary-200 text-lg max-w-xl mx-auto mb-8">Arxitekturaviy g'oyangizni fotorealistik tasvirlarga aylantiramiz. Keling, gaplashaylik.</p>
                <a href="{{ route('contact') }}"
                   class="magnetic btn-press inline-flex items-center gap-2 px-7 py-3.5 bg-white text-primary-800 font-medium rounded-xl hover:bg-primary-50 shadow-lg shadow-primary-900/30 transition-all duration-250">
                    Xabar yuborish
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
