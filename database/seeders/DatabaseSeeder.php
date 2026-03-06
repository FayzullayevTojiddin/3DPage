<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Post Categories
        $categories = [
            PostCategory::create(['title' => '3D Vizualizatsiya', 'is_active' => true]),
            PostCategory::create(['title' => 'Arxitektura', 'is_active' => true]),
            PostCategory::create(['title' => 'Interior dizayn', 'is_active' => true]),
            PostCategory::create(['title' => 'Texnologiya', 'is_active' => true]),
        ];

        // Posts
        $posts = [
            [
                'title' => 'Arxitekturaviy vizualizatsiya: 2026 yil tendensiyalari',
                'short_description' => '3D vizualizatsiya sohasidagi eng so\'nggi texnologiyalar, real-time rendering va AI yordamida loyihalash haqida.',
                'description' => '<h2>Vizualizatsiyaning yangi davri</h2><p>2026-yilda arxitekturaviy vizualizatsiya sohasida inqilobiy o\'zgarishlar kuzatilmoqda. Real-time ray tracing, AI asosidagi material generatsiyasi va virtual reallik kundalik ish jarayonimizning ajralmas qismiga aylandi.</p><h3>Asosiy tendensiyalar</h3><p>Birinchi navbatda, <strong>real-time rendering</strong> texnologiyalari sezilarli rivojlandi. Unreal Engine 5 va Twinmotion kabi vositalar orqali mijozlarga loyihani jonli ko\'rsatish imkoniyati paydo bo\'ldi.</p><p>Ikkinchidan, <strong>AI asosidagi dizayn</strong> vositalari — Midjourney, Stable Diffusion va maxsus arxitektura AI modellari dastlabki konseptlarni yaratishda katta yordam bermoqda.</p><h3>Maslahatlar</h3><ul><li>Real-time rendering vositalarini o\'rganing</li><li>AI vositalarini konsept bosqichida qo\'llang</li><li>VR prezentatsiyalarni taklif qiling</li><li>Fotorealistik sifatga e\'tibor bering</li></ul>',
                'category' => 0,
            ],
            [
                'title' => 'Interior dizaynda yorug\'lik san\'ati',
                'short_description' => 'Tabiiy va sun\'iy yoritishning 3D vizualizatsiyadagi roli hamda professional rendering sirlari.',
                'description' => '<h2>Yorug\'lik — dizaynning asosi</h2><p>Arxitektura va interior dizaynda yorug\'lik eng muhim elementlardan biri. To\'g\'ri yoritish rejasi fazoni kengaytiradi, kayfiyat yaratadi va arxitekturaviy detallarni ta\'kidlaydi.</p><h3>Tabiiy yorug\'lik bilan ishlash</h3><p><strong>Deraza joylashuvi</strong> — shimoliy va janubiy tomonlardan tushadigan yorug\'lik xarakteristikasi butunlay farq qiladi. Vizualizatsiyada buni to\'g\'ri aks ettirish muhim.</p><p><strong>Kun davomidagi o\'zgarishlar</strong> — ertalabki yumshoq yorug\'lik, tushlik vaqtidagi keskin soyalar va kechki iliq ranglar — har biri alohida atmosfera yaratadi.</p><h3>3D renderingda yoritish texnikalari</h3><ol><li>HDRI xaritalaridan to\'g\'ri foydalaning</li><li>Global Illumination sozlamalarini optimallang</li><li>IES profillari bilan sun\'iy yoritgichlarni simulyatsiya qiling</li><li>Post-processing orqali yakuniy atmosferani yarating</li></ol>',
                'category' => 2,
            ],
            [
                'title' => 'Zamonaviy arxitektura: minimalizm va funksionallik',
                'short_description' => 'Hozirgi zamon arxitekturasida minimalist yondashuv va uning 3D vizualizatsiyadagi aks etishi.',
                'description' => '<h2>Minimalizm falsafasi</h2><p>Zamonaviy arxitekturada minimalizm shunchaki trend emas — bu hayot falsafasi. "Kamroq — ko\'proq" tamoyili bino dizaynidan tortib uning vizualizatsiyasigacha barcha bosqichlarda namoyon bo\'ladi.</p><h3>Minimalist arxitektura tamoyillari</h3><p><strong>Toza chiziqlar</strong> — sodda geometrik shakllar va aniq proporsiyalar minimalist binoning asosi hisoblanadi.</p><p><strong>Materiallar palittrasi</strong> — beton, shisha, po\'lat va tabiiy yog\'och — cheklangan materiallar to\'plami kuchli vizual ta\'sir qoldiradi.</p><p><strong>Fazoviy ochiqliq</strong> — katta derazalar, ochiq planlar va ichki-tashqi makonning uyg\'unligi.</p><h3>Vizualizatsiyada minimalizm</h3><ol><li>Keraksiz detallardan qoching</li><li>Materiallar teksturasiga alohida e\'tibor bering</li><li>Yorug\'lik va soyalardan maksimal foydalaning</li><li>Kompozitsiyada bo\'sh joyni qadrlan</li></ol>',
                'category' => 1,
            ],
            [
                'title' => 'V-Ray vs Corona: qaysi rendererni tanlash kerak?',
                'short_description' => 'Eng mashhur rendering dvigatellarini solishtirish va har birining kuchli tomonlari.',
                'description' => '<h2>Renderer tanlash — muhim qaror</h2><p>3D vizualizatsiya sohasida rendering dvigatelini tanlash loyiha sifati va ish tezligiga bevosita ta\'sir qiladi. V-Ray va Corona Renderer eng ko\'p ishlatiladigan vositalar hisoblanadi.</p><h3>V-Ray</h3><p><strong>V-Ray</strong> — sanoat standarti. 20 yildan ortiq tajribaga ega bo\'lib, deyarli barcha 3D dasturlarda ishlaydi. GPU va CPU rendering imkoniyatlari mavjud.</p><p><strong>Kuchli tomonlari:</strong> Moslashuvchanlik, keng sozlamalar, GPU tezlashtirish, VRscans materiallari.</p><h3>Corona Renderer</h3><p><strong>Corona</strong> — soddalik va sifat uyg\'unligi. O\'rganish oson, natijalar esa professional darajada.</p><p><strong>Kuchli tomonlari:</strong> Oson interfeys, tez natija, ajoyib yorug\'lik simulyatsiyasi, interaktiv rendering.</p><h3>Qaysi birini tanlash kerak?</h3><ul><li>Boshlang\'ich dizaynerlar uchun — Corona</li><li>Animatsiya va VFX uchun — V-Ray</li><li>Arxitekturaviy vizualizatsiya — ikkalasi ham a\'lo</li><li>Tezlik muhim bo\'lsa — V-Ray GPU</li></ul>',
                'category' => 3,
            ],
            [
                'title' => 'Arxitekturaviy animatsiya yaratish jarayoni',
                'short_description' => 'Bino va makon animatsiyalarini professional darajada yaratishning bosqichlari va sirlari.',
                'description' => '<h2>Animatsiya — loyihani jonlantirish</h2><p>Statik renderlardan farqli ravishda, arxitekturaviy animatsiya mijozga binoni to\'liq his qilish imkonini beradi. Kamera harakati, yorug\'lik o\'zgarishlari va muhit elementlari birgalikda kuchli ta\'sir ko\'rsatadi.</p><h3>Animatsiya yaratish bosqichlari</h3><p><strong>1. Storyboard</strong> — kamera yo\'nalishini va asosiy kadrlarni rejalashtiring. Har bir sahnaning maqsadi aniq bo\'lishi kerak.</p><p><strong>2. Kamera harakati</strong> — silliq va tabiiy harakatlar. Arxitektura animatsiyalarida sekin, oqilona harakatlar afzal.</p><p><strong>3. Muhit va atmosfera</strong> — daraxtlar, odamlar, transport — hayotiy elementlar animatsiyani realistik qiladi.</p><h3>Texnik maslahatlar</h3><ul><li>24-30 FPS — arxitektura animatsiyalari uchun yetarli</li><li>Motion blur — harakatni tabiiy ko\'rsatadi</li><li>Post-production — DaVinci Resolve yoki After Effects</li><li>Musiqa va ovoz effektlari — atmosferani kuchaytiradi</li></ul>',
                'category' => 0,
            ],
            [
                'title' => 'Virtual reallik (VR) arxitekturada',
                'short_description' => 'VR texnologiyasining arxitekturaviy loyihalashdagi o\'rni va kelajagi.',
                'description' => '<h2>VR — arxitekturaning kelajagi</h2><p>Virtual reallik texnologiyasi arxitektura sohasida inqilob yashamoqda. Endi mijozlar bino qurilishidan oldin uni ichidan "yurish" va his qilish imkoniyatiga ega.</p><h3>VR ning afzalliklari</h3><p><strong>Fazoviy his</strong> — 2D chizmalar va hatto 3D renderlar ham fazoni to\'liq his ettirib bera olmaydi. VR esa haqiqiy masshtab va proporsiyalarni ko\'rsatadi.</p><p><strong>Real-time o\'zgartirishlar</strong> — mijoz VR muhitida turib, material, rang yoki mebel o\'zgartirishlarini darhol ko\'rishi mumkin.</p><p><strong>Xatolarni erta aniqlash</strong> — qurilishdan oldin dizayn xatolarini topish katta xarajatlarni tejaydi.</p><h3>Ishlatilayotgan vositalar</h3><ul><li><strong>Enscape</strong> — SketchUp va Revit bilan integratsiya</li><li><strong>Twinmotion</strong> — Unreal Engine asosidagi VR</li><li><strong>Unreal Engine</strong> — eng yuqori sifat uchun</li><li><strong>Meta Quest</strong> — simlardan xoli VR tajriba</li></ul>',
                'category' => 3,
            ],
            [
                'title' => 'Landshaft dizayni va 3D modellashtirish',
                'short_description' => 'Tashqi makon dizaynini 3D muhitda yaratish usullari va professional maslahatlar.',
                'description' => '<h2>Landshaft — arxitekturaning davomi</h2><p>Bino dizayni faqat devorlar ichida tugamaydi. Atrofidagi landshaft — bog\'lar, yo\'laklar, suv inshootlari — binoning ajralmas qismi hisoblanadi.</p><h3>3D landshaft modellashtirish</h3><p><strong>Relief yaratish</strong> — yer yuzasi topografiyasini to\'g\'ri modellashtirish loyiha realizmining asosi.</p><p><strong>O\'simliklar kutubxonasi</strong> — daraxtlar, butalar, gullar — har biri alohida modellashtiriladi yoki scatter vositalari yordamida joylashtiriladi.</p><p><strong>Suv elementlari</strong> — hovuzlar, favvoralar, suniy ko\'llar — suv simulyatsiyasi alohida mahorat talab qiladi.</p><h3>Foydali vositalar</h3><ul><li><strong>Forest Pack</strong> — o\'simliklarni avtomatik joylashtirish</li><li><strong>iToo RailClone</strong> — parametrik arxitektura elementlari</li><li><strong>Quixel Megascans</strong> — fotorealistik materiallar</li><li><strong>SpeedTree</strong> — professional daraxt modellari</li></ul>',
                'category' => 1,
            ],
            [
                'title' => '3ds Max vs Blender: arxitektura uchun qaysi biri yaxshiroq?',
                'short_description' => 'Ikki mashhur 3D dasturni arxitekturaviy vizualizatsiya nuqtai nazaridan solishtirish.',
                'description' => '<h2>To\'g\'ri vositani tanlash</h2><p>3D modellashtirish dasturini tanlash — har bir vizualizatsiya mutaxassisining muhim qarori. 3ds Max va Blender eng ko\'p muhokama qilinadigan tanlov.</p><h3>Autodesk 3ds Max</h3><p><strong>3ds Max</strong> — arxitekturaviy vizualizatsiyada sanoat standarti. 30+ yillik tarix, keng plugin ekotizimi.</p><p><strong>Afzalliklari:</strong> V-Ray/Corona integratsiyasi, Forest Pack, RailClone, sanoat standarti, katta jamiyat.</p><p><strong>Kamchiliklari:</strong> Yuqori narx (yillik litsenziya), faqat Windows.</p><h3>Blender</h3><p><strong>Blender</strong> — bepul va ochiq kodli. So\'nggi yillarda sifat jihatidan professional darajaga yetdi.</p><p><strong>Afzalliklari:</strong> Bepul, barcha platformalarda ishlaydi, Cycles rendereri, tez rivojlanish.</p><p><strong>Kamchiliklari:</strong> Arxitektura uchun kamroq maxsus vositalar, plugin ekotizimi kichikroq.</p><h3>Xulosa</h3><ul><li>Professional studiya uchun — 3ds Max</li><li>Boshlang\'ich va mustaqil ish uchun — Blender</li><li>Ikkalasini bilish — eng yaxshi variant</li></ul>',
                'category' => 3,
            ],
        ];

        foreach ($posts as $i => $postData) {
            $postNum = $i + 1;
            Post::create([
                'post_category_id' => $categories[$postData['category']]->id,
                'image' => 'posts/post_' . $postNum . '.jpg',
                'title' => $postData['title'],
                'short_description' => $postData['short_description'],
                'description' => $postData['description'],
                'photos' => [
                    'posts/post_' . $postNum . '_gallery_1.jpg',
                    'posts/post_' . $postNum . '_gallery_2.jpg',
                    'posts/post_' . $postNum . '_gallery_3.jpg',
                    'posts/post_' . $postNum . '_gallery_4.jpg',
                ],
                'is_active' => true,
                'created_at' => now()->subDays(count($posts) - $i),
            ]);
        }

        // Projects
        $projects = [
            [
                'title' => 'Zamonaviy turar-joy majmuasi — "Oasis Residence"',
                'short_description' => 'Toshkent shahrida 12 qavatli premium turar-joy majmuasining to\'liq arxitekturaviy vizualizatsiyasi. Eksteryer va interior renderlari.',
                'description' => '<h2>Loyiha haqida</h2><p>Oasis Residence — Toshkent shahri markazida joylashgan zamonaviy turar-joy majmuasi. Loyiha minimalist arxitektura uslubida ishlab chiqilgan bo\'lib, tabiiy materiallar va keng oynali fasadlar bilan ajralib turadi.</p><h3>Bajarilgan ishlar</h3><ul><li>To\'liq eksteryer vizualizatsiya (4 fasad)</li><li>Umumiy hududlar vizualizatsiyasi (lobbi, dam olish zonasi)</li><li>Namuna xonadonlar interieri (3 xil tartib)</li><li>Landshaft dizayni va obodonlashtirish</li><li>Kechgi va kunduzgi rendering variantlari</li><li>360° VR panoramalar</li></ul><h3>Texnologiyalar</h3><p>3ds Max, Corona Renderer, Quixel Megascans, Adobe Photoshop, Twinmotion VR</p><h3>Natijalar</h3><p>Vizualizatsiya materiallari sotuv jarayonida qo\'llanildi. Dastlabki 3 oyda <strong>85%</strong> xonadonlar sotildi. Mijoz qo\'shimcha 2 ta loyiha buyurtma berdi.</p>',
            ],
            [
                'title' => 'Premium ofis markazi — "Silk Tower"',
                'short_description' => 'A sinf ofis binosi konsepti. Shisha fasad, smart boshqaruv va zamonaviy ish muhiti vizualizatsiyasi.',
                'description' => '<h2>Loyiha haqida</h2><p>Silk Tower — 18 qavatli A sinf ofis markazi konsepti. Energiya tejamkor dizayn, shisha fasad va zamonaviy smart boshqaruv tizimlari bilan jihozlangan.</p><h3>Bajarilgan ishlar</h3><ul><li>Kontseptual dizayn va massa modellashtirish</li><li>Fasad variantlari (3 xil konsept)</li><li>Interior vizualizatsiya (lobbi, ofis qavatlari, konferens-zallar)</li><li>Atrof-muhit kontekstida joylashuv</li><li>Flythrough animatsiya (2 daqiqa)</li><li>Marketing materiallari uchun renderlar</li></ul><h3>Texnologiyalar</h3><p>3ds Max, V-Ray 6, Unreal Engine 5, After Effects, DaVinci Resolve</p><h3>Natijalar</h3><p>Loyiha investorlar prezentatsiyasida taqdim etildi va <strong>$15M</strong> investitsiya jalb qilindi. Qurilish 2025-yilda boshlangan.</p>',
            ],
            [
                'title' => 'Boutique mehmonxona — "Caravan Hotel"',
                'short_description' => 'Buxoro shahridagi boutique mehmonxona loyihasi. Milliy uslub va zamonaviy qulayliklar uyg\'unligi.',
                'description' => '<h2>Loyiha haqida</h2><p>Caravan Hotel — Buxoro shahri tarixiy markazida joylashgan boutique mehmonxona. Milliy arxitektura an\'analari zamonaviy qulayliklar bilan uyg\'unlashtirilgan noyob loyiha.</p><h3>Bajarilgan ishlar</h3><ul><li>Eksteryer vizualizatsiya (milliy uslubda zamonaviy talqin)</li><li>20 ta xona interieri (4 xil toifa)</li><li>Restoran va lobi barlari</li><li>Ichki hovli va bog\' vizualizatsiyasi</li><li>Kechgi yoritish ssenariysi</li><li>VR walkthrough prezentatsiya</li></ul><h3>Texnologiyalar</h3><p>3ds Max, Corona Renderer, Substance Painter, Photoshop, Enscape VR</p><h3>Natijalar</h3><p>Loyiha xalqaro arxitektura tanlovida <strong>"Eng yaxshi mehmonxona dizayni"</strong> nominatsiyasiga saralandi. Qurilish muvaffaqiyatli yakunlandi.</p>',
            ],
            [
                'title' => 'Zamonaviy villa — "White Cliff"',
                'short_description' => 'Tog\' yonbag\'ridagi minimalist villaning to\'liq arxitekturaviy vizualizatsiyasi. Tabiat va arxitektura uyg\'unligi.',
                'description' => '<h2>Loyiha haqida</h2><p>White Cliff — Chimyon tog\'lari etagida joylashgan zamonaviy villa loyihasi. Minimalist dizayn va tabiat bilan uyg\'unlik asosiy g\'oya sifatida tanlangan.</p><h3>Bajarilgan ishlar</h3><ul><li>Kontseptual dizayn ishlab chiqish</li><li>To\'liq eksteryer vizualizatsiya (4 mavsumda)</li><li>Interior vizualizatsiya (10 xona)</li><li>Basseyn va tashqi dam olish zonasi</li><li>Landshaft va bog\' dizayni</li><li>Kunduzgi va kechgi renderlar</li></ul><h3>Texnologiyalar</h3><p>3ds Max, Corona Renderer, Forest Pack, Quixel Megascans, Photoshop</p><h3>Natijalar</h3><p>Loyiha CGarchitect tasviriy tanlovida <strong>Top 20</strong> ga kirdi. Mijoz loyihani to\'liq amalga oshirdi va 2025-yilda qurilish yakunlandi.</p>',
            ],
            [
                'title' => 'Savdo markazi — "Central Plaza"',
                'short_description' => 'Ko\'p funksiyali savdo-ko\'ngilochar markazi loyihasi. Interior va eksteryer vizualizatsiyasi.',
                'description' => '<h2>Loyiha haqida</h2><p>Central Plaza — Toshkent shahrida rejalashtirilgan yirik savdo-ko\'ngilochar markazi. 5 qavatli bino tarkibida do\'konlar, restoran zonasi, kinoteatr va bolalar markazi joylashgan.</p><h3>Bajarilgan ishlar</h3><ul><li>Eksteryer konseptual vizualizatsiya</li><li>Interior vizualizatsiya (umumiy hududlar, restoran zonasi)</li><li>Signage va navigatsiya dizayni</li><li>Kechgi fasad yoritish loyihasi</li><li>Masterplan va parking vizualizatsiyasi</li><li>Marketing prezentatsiya animatsiyasi (3 daqiqa)</li></ul><h3>Texnologiyalar</h3><p>3ds Max, V-Ray 6, Unreal Engine 5, After Effects, Premiere Pro</p><h3>Natijalar</h3><p>Prezentatsiya materiallari asosida investitsiya kengashi loyihani <strong>100% tasdiqladi</strong>. Qurilish ishlari 2025-yil boshida boshlangan.</p>',
            ],
            [
                'title' => 'Premium restoran — "Silk Road Kitchen"',
                'short_description' => 'Toshkentdagi premium restoran interierining to\'liq vizualizatsiyasi. Sharq va zamonaviy uslub sintezi.',
                'description' => '<h2>Loyiha haqida</h2><p>Silk Road Kitchen — sharqona mehmondo\'stlik an\'analari va zamonaviy dizayn yechimlarini birlashtirgan premium restoran loyihasi. Interior dizayn konseptidan to\'liq vizualizatsiyagacha.</p><h3>Bajarilgan ishlar</h3><ul><li>Interior konsept dizayn ishlab chiqish</li><li>Asosiy zal vizualizatsiyasi (200 o\'rinli)</li><li>VIP xonalar (4 ta alohida xona)</li><li>Bar va lounge zonasi</li><li>Oshxona va xizmat hududlari</li><li>Materiallar va mebel tanlash vizualizatsiyasi</li></ul><h3>Texnologiyalar</h3><p>3ds Max, Corona Renderer, Substance Designer, Marvelous Designer, Photoshop</p><h3>Natijalar</h3><p>Restoran 2024-yilda ochildi va birinchi oyidayoq <strong>Trip Advisor Top 10</strong> ga kirdi. Dizayn mahalliy media tomonidan keng yoritildi.</p>',
            ],
        ];

        foreach ($projects as $i => $projectData) {
            $projNum = $i + 1;
            Project::create([
                'image' => 'projects/project_' . $projNum . '.jpg',
                'title' => $projectData['title'],
                'short_description' => $projectData['short_description'],
                'description' => $projectData['description'],
                'photos' => [
                    'projects/project_' . $projNum . '_gallery_1.jpg',
                    'projects/project_' . $projNum . '_gallery_2.jpg',
                    'projects/project_' . $projNum . '_gallery_3.jpg',
                    'projects/project_' . $projNum . '_gallery_4.jpg',
                    'projects/project_' . $projNum . '_gallery_5.jpg',
                    'projects/project_' . $projNum . '_gallery_6.jpg',
                ],
                'is_active' => true,
                'created_at' => now()->subDays(count($projects) - $i),
            ]);
        }

        // Messages
        $messages = [
            ['full_name' => 'Aziz Karimov', 'email' => 'aziz@example.com', 'phone' => '+998901234567', 'message_title' => 'Villa vizualizatsiyasi', 'message' => 'Salom, Chirchiq yonida qurilayotgan villa loyihamiz uchun 3D vizualizatsiya kerak edi. Narxlar va muddatlar haqida ma\'lumot bersangiz.', 'status' => 'new'],
            ['full_name' => 'Dilnoza Rahimova', 'email' => 'dilnoza@example.com', 'phone' => '+998931234567', 'message_title' => 'Hamkorlik taklifi', 'message' => 'Sizning portfoliongiz bilan tanishdim. Bizning arxitektura byurosi bilan doimiy hamkorlik qilish imkoniyati bormi?', 'status' => 'read', 'viewed_at' => now()],
            ['full_name' => 'Sardor Toshmatov', 'email' => 'sardor@example.com', 'phone' => '+998941234567', 'message_title' => 'Ofis interior dizayni', 'message' => 'Yangi ofisimiz uchun interior dizayn va 3D vizualizatsiya xizmati kerak. 500 kv.m. maydon. Batafsil gaplashsak.', 'status' => 'new'],
        ];

        foreach ($messages as $msg) {
            Message::create($msg);
        }
    }
}
