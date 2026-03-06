@extends('layouts.app')

@section('title', 'Biz haqimizda')

@section('content')

{{-- Header --}}
<section class="pt-32 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <p class="text-sm font-semibold text-primary-600 dark:text-primary-400 mb-3">Biz haqimizda</p>
        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tighter leading-tight">
            Makon va yorug'lik<br>
            <span class="gradient-text">bizning san'atimiz.</span>
        </h1>
        <p class="mt-6 text-lg text-surface-500 dark:text-surface-400 max-w-2xl mx-auto">
            2014-yildan beri arxitekturaviy vizualizatsiya sohasida faoliyat yuritib kelmoqdamiz. Turar-joy, tijorat va mehmonxona loyihalarini fotorealistik darajada tasvirlaymiz.
        </p>
    </div>
</section>

{{-- Stats --}}
<section class="pb-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 stagger-children">
            @foreach([
                ['50+', 'Vizualizatsiya loyihalari', 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z'],
                ['30+', 'Arxitektura byurolari', 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
                ['10+', 'Yillik tajriba', 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['8', '3D mutaxassislar', 'M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342']
            ] as $stat)
                <div class="tilt-card card-hover rounded-2xl p-6 bg-white dark:bg-surface-900 border border-surface-200 dark:border-surface-800 surface-elevated text-center">
                    <div class="w-12 h-12 mx-auto mb-4 rounded-xl bg-primary-50 dark:bg-primary-950/50 flex items-center justify-center">
                        <svg class="w-6 h-6 text-primary-600 dark:text-primary-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat[2] }}"/></svg>
                    </div>
                    <div class="text-3xl font-bold gradient-text">{{ $stat[0] }}</div>
                    <p class="mt-1 text-sm text-surface-500 dark:text-surface-400">{{ $stat[1] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Mission --}}
<section class="py-24 bg-surface-50/50 dark:bg-surface-900/30 blueprint-grid">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="reveal">
                <p class="text-xs font-medium text-primary-600 dark:text-primary-400 mb-3 uppercase tracking-widest">Missiya</p>
                <h2 class="text-3xl sm:text-4xl font-bold tracking-tighter mb-6">Maqsadimiz — mukammal vizualizatsiya</h2>
                <p class="text-surface-500 dark:text-surface-400 text-lg leading-relaxed mb-6">
                    Har bir loyihaga alohida yondashib, arxitektor va dizaynerlarning g'oyasini eng yuqori sifatda fotorealistik tasvirlarga aylantiramiz.
                </p>
                <p class="text-surface-500 dark:text-surface-400 leading-relaxed">
                    Jamoamiz 3ds Max, V-Ray, Corona Renderer, Unreal Engine va boshqa zamonaviy vositalarni mukammal biladi. Real-time rendering va VR texnologiyalarini qo'llaymiz.
                </p>
            </div>
            <div class="rounded-2xl overflow-hidden bg-gradient-to-br from-primary-800 via-primary-700 to-primary-900 p-10 text-white relative reveal reveal-delay-2">
                <div class="absolute top-0 right-0 w-40 h-40 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                <blockquote class="relative text-xl font-medium leading-relaxed italic">
                    "Har bir loyiha — bu yangi fazoviy hikoya. Biz yorug'lik, material va makon orqali hissiyotlar yaratamiz."
                </blockquote>
                <div class="mt-6 pt-6 border-t border-white/20">
                    <div class="font-semibold">Arxiform jamoasi</div>
                    <div class="text-primary-200 text-sm">3D vizualizatsiya studiyasi</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Features --}}
<section class="py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <p class="text-xs font-medium text-primary-600 dark:text-primary-400 mb-3 uppercase tracking-widest">Afzalliklar</p>
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tighter">Nima uchun bizni tanlashadi?</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-6 stagger-children">
            @foreach([
                ['Fotorealistik rendering', "Eng yuqori sifatdagi renderlar — V-Ray va Corona Renderer yordamida.", 'M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z'],
                ['VR prezentatsiyalar', "Virtual reallik yordamida loyihani ichidan ko'ring va his qiling.", 'M21 7.5l-2.25-1.313M21 7.5v2.25m0-2.25l-2.25 1.313M3 7.5l2.25-1.313M3 7.5l2.25 1.313M3 7.5v2.25m9 3l2.25-1.313M12 12.75l-2.25-1.313M12 12.75V15m0 6.75l2.25-1.313M12 21.75V19.5m0 2.25l-2.25-1.313m0-16.875L12 2.25l2.25 1.313M21 14.25v2.25l-2.25 1.313m-13.5 0L3 16.5v-2.25'],
                ['Tezkor muddat', "Loyihalarni belgilangan muddat ichida topshiramiz.", 'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z'],
                ['Arxitekturaviy animatsiya', "Flythrough va walkthrough animatsiyalar bilan loyihani jonlantiring.", 'M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125M3.375 19.5h1.5C5.496 19.5 6 18.996 6 18.375m-2.625 0V5.625m0 12.75v-12.75m0 0A1.125 1.125 0 014.5 4.5h15a1.125 1.125 0 011.125 1.125v12.75M3.375 19.5h17.25m0 0a1.125 1.125 0 001.125-1.125M20.625 19.5h-1.5C18.504 19.5 18 18.996 18 18.375m3.75 0v-12.75'],
                ['Individual yondashuv', "Har bir loyihaga alohida e'tibor — sizning g'oyangiz noyobdir.", 'M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42'],
                ['Shaffof jarayon', "Loyiha bosqichlari haqida muntazam hisobotlar va ko'rib chiqish.", 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z'],
            ] as $feature)
                <div class="group tilt-card card-hover rounded-2xl p-6 bg-white dark:bg-surface-900 border border-surface-200 dark:border-surface-800 surface-elevated">
                    <div class="w-11 h-11 rounded-xl bg-primary-50 dark:bg-primary-950/50 flex items-center justify-center mb-4 group-hover:bg-primary-100 dark:group-hover:bg-primary-900/30 transition-colors duration-200">
                        <svg class="w-5 h-5 text-primary-600 dark:text-primary-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $feature[2] }}"/></svg>
                    </div>
                    <h3 class="text-base font-semibold mb-2">{{ $feature[0] }}</h3>
                    <p class="text-sm text-surface-500 dark:text-surface-400 leading-relaxed">{{ $feature[1] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="py-24 bg-surface-50/50 dark:bg-surface-900/30">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal">
        <h2 class="text-3xl sm:text-4xl font-bold tracking-tighter mb-4">Loyihangizni vizuallashtramizmi?</h2>
        <p class="text-lg text-surface-500 dark:text-surface-400 mb-8">Arxitekturaviy loyihangiz haqida gaplashaylik. Bepul konsultatsiya oling.</p>
        <a href="{{ route('contact') }}" class="magnetic btn-press inline-flex items-center gap-2 px-7 py-3.5 bg-primary-700 hover:bg-primary-600 dark:bg-primary-600 dark:hover:bg-primary-500 text-white font-medium rounded-xl shadow-lg shadow-primary-700/20 transition-all duration-250">
            Bog'lanish
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
        </a>
    </div>
</section>

@endsection
