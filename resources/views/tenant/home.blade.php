@php
    $settings = $homepage?->settings ?? [];
    $brand = $company?->color ?: '#c66742';
    $restaurantName = $company?->name ?? 'مطعمنا';
    $heroImage = $homepage?->hero_image ? Storage::url($homepage->hero_image) : asset('images/tenant-site/restaurant-hero.png');
    $storyImage = $homepage?->story_image ? Storage::url($homepage->story_image) : $heroImage;
    $currency = $company?->currency?->symbol ?? 'ج.م';
    $testimonials = collect(data_get($settings, 'testimonials', []));
@endphp
<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ str_starts_with(app()->getLocale(), 'ar') ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $homepage?->meta_description ?: 'أكل طازج، قهوة مظبوطة وتجربة تستاهل تتكرر.' }}">
    <title>{{ $homepage?->meta_title ?: $restaurantName }}</title>
    <style>
        :root{--brand:{{ $brand }};--ink:#17201d;--cream:#f8f3e9;--paper:#fffdf8;--olive:#6f7545;--muted:#6d716d;font-family:Tahoma,"Segoe UI",sans-serif}*{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;color:var(--ink);background:var(--paper);line-height:1.7}a{color:inherit;text-decoration:none}img{display:block;width:100%}button{font:inherit}.container{width:min(1180px,calc(100% - 40px));margin-inline:auto}
        .header{position:sticky;top:0;z-index:30;color:#fff;background:rgba(23,32,29,.96);border-bottom:1px solid #ffffff1a;backdrop-filter:blur(14px)}.header-row{min-height:76px;display:flex;align-items:center;gap:28px}.logo{display:flex;align-items:center;gap:12px;margin-inline-end:auto;font-weight:800;font-size:1.15rem}.logo-mark{width:43px;height:43px;display:grid;place-items:center;border-radius:50%;background:var(--brand);font-size:1.3rem}.nav{display:flex;align-items:center;gap:24px;font-size:.94rem}.nav a:hover{color:#efc5a6}.btn{display:inline-flex;justify-content:center;align-items:center;min-height:47px;padding:10px 22px;border:0;border-radius:999px;color:#fff;background:var(--brand);font-weight:800;cursor:pointer}.btn-light{color:var(--ink);background:#fff}.menu-toggle{display:none;color:#fff;background:transparent;border:1px solid #ffffff4d;border-radius:10px;width:43px;height:43px}
        .hero{min-height:690px;display:grid;align-items:end;color:#fff;background:linear-gradient(90deg,#0d1411e6,#0d141140),url('{{ $heroImage }}') center/cover}.hero-content{padding-block:105px 90px;max-width:690px}.eyebrow{margin:0 0 12px;color:#dca57d;font-weight:800;letter-spacing:.08em}h1,h2,h3,p{margin-top:0}h1{margin-bottom:22px;font-size:clamp(2.8rem,7vw,5.8rem);line-height:1.02;letter-spacing:-.04em}.hero p{max-width:610px;margin-bottom:30px;font-size:1.14rem;color:#f4eee7}.actions{display:flex;flex-wrap:wrap;gap:12px}
        .section{padding-block:90px}.section-head{display:flex;justify-content:space-between;align-items:end;gap:20px;margin-bottom:35px}.section-head h2,.story-copy h2,.reservation h2{margin-bottom:8px;font-size:clamp(2rem,4vw,3.25rem);line-height:1.15}.muted{color:var(--muted)}.category{margin-top:42px}.category-title{padding-bottom:10px;border-bottom:2px solid #e7dccb;font-size:1.45rem}.menu-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}.dish{min-height:180px;padding:24px;display:flex;flex-direction:column;border:1px solid #eadfce;border-radius:18px;background:#fff;box-shadow:0 10px 35px #231f170d}.dish h3{margin-bottom:8px;font-size:1.12rem}.dish p{flex:1;color:var(--muted);font-size:.92rem}.price{color:var(--brand);font-weight:900}.empty-menu{grid-column:1/-1;padding:40px;text-align:center;border:1px dashed #cfbea7;border-radius:18px;color:var(--muted)}
        .channels{padding-block:32px;color:#fff;background:var(--olive)}.channel-row{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}.channel{display:flex;align-items:center;gap:13px}.channel-icon{width:45px;height:45px;display:grid;flex:0 0 auto;place-items:center;border-radius:50%;background:#ffffff24;font-size:1.3rem}.story{background:var(--cream)}.story-grid{display:grid;grid-template-columns:1fr 1fr;gap:70px;align-items:center}.story-image{height:520px;object-fit:cover;border-radius:28px 6px}.prose{color:#515955}.reservation{padding-block:80px;color:#fff;text-align:center;background:linear-gradient(#1a221ed1,#1a221ed1),url('{{ $heroImage }}') center/cover fixed}.reservation p{max-width:650px;margin:0 auto 25px;color:#eee9e1}.branch-grid,.testimonial-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}.branch,.quote{padding:25px;border-radius:18px;background:var(--cream)}.branch h3,.quote h3{margin-bottom:7px}.quote p{font-size:1.05rem}
        .footer{padding-block:55px 25px;color:#e9e5dc;background:#17201d}.footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr;gap:35px;padding-bottom:35px}.footer a{display:block;margin-block:7px;color:#c9ccc6}.copyright{padding-top:20px;border-top:1px solid #ffffff1f;color:#9ba29d;font-size:.88rem}.floating-order{position:fixed;inset-inline-end:22px;bottom:22px;z-index:25;box-shadow:0 12px 32px #0000003d}
        @media(max-width:900px){.menu-grid,.branch-grid,.testimonial-grid{grid-template-columns:repeat(2,1fr)}.channel-row{grid-template-columns:repeat(2,1fr)}.story-grid{gap:35px}.header>.btn{display:none}}
        @media(max-width:720px){.container{width:min(100% - 28px,1180px)}.header-row{min-height:68px}.menu-toggle{display:block}.header-row>.btn{display:none}.nav{display:none;position:absolute;inset-inline:14px;top:67px;padding:18px;flex-direction:column;align-items:stretch;background:#17201d;border-radius:0 0 16px 16px}.nav.is-open{display:flex}.hero{min-height:620px;background-position:62% center}.hero-content{padding-block:90px 60px}.section{padding-block:65px}.section-head{align-items:start;flex-direction:column}.menu-grid,.branch-grid,.testimonial-grid,.story-grid,.footer-grid{grid-template-columns:1fr}.story-image{height:340px}.channel-row{grid-template-columns:1fr}.floating-order{inset-inline:14px;bottom:14px}}
    </style>
</head>
<body>
<header class="header"><div class="container header-row"><a class="logo" href="{{ route('tenant.home') }}"><span class="logo-mark">✦</span><span>{{ $restaurantName }}</span></a><nav class="nav" id="site-nav" aria-label="التنقل الرئيسي"><a href="#menu">المنيو</a><a href="#story">حكايتنا</a><a href="#branches">الفروع</a>@foreach($navigationPages as $page)<a href="{{ route('tenant.pages.show',$page->slug) }}">{{ $page->title }}</a>@endforeach</nav><a class="btn" href="{{ data_get($settings,'primary_cta_url','#menu') }}">{{ data_get($settings,'primary_cta_label','اطلب دلوقتي') }}</a><button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="فتح القائمة">☰</button></div></header>
<main>
    <section class="hero"><div class="container hero-content"><p class="eyebrow">طازة كل يوم • معمول بحب</p><h1>{{ $homepage?->title ?: 'الطعم اللي بتحبه.. في مكانك المفضل' }}</h1><p>{{ $homepage?->meta_description ?: 'أطباق محضّرة من مكونات مختارة، قهوة مظبوطة، وخدمة سريعة سواء هتاكل عندنا أو تطلب لحد عندك.' }}</p><div class="actions"><a class="btn" href="{{ data_get($settings,'primary_cta_url','#menu') }}">{{ data_get($settings,'primary_cta_label','شوف المنيو واطلب') }}</a><a class="btn btn-light" href="{{ data_get($settings,'reservation_url','#reservation') }}">{{ data_get($settings,'reservation_label','احجز ترابيزة') }}</a></div></div></section>
    <section class="section" id="menu"><div class="container"><div class="section-head"><div><p class="eyebrow">من مطبخنا</p><h2>{{ $campaignMenu['name'] ?? 'اختيارات معمولة لكل مزاج' }}</h2><p class="muted">المنيو والأسعار بتتحدث تلقائيًا من نظام الكاشير.</p></div></div>@forelse($products as $category=>$items)<div class="category"><h3 class="category-title">{{ $category }}</h3><div class="menu-grid">@foreach(($campaignMenu ? $items : $items->take(6)) as $item)<article class="dish"><h3>{{ $item['name'] }}</h3><p>{{ $item['description'] ?? 'طبق طازج بيتحضّر مخصوص علشانك.' }}</p><span class="price">{{ number_format((float)($item['price'] ?? 0),2) }} {{ $currency }}</span></article>@endforeach</div></div>@empty<div class="menu-grid"><div class="empty-menu">المنيو هتظهر هنا تلقائيًا بعد نشرها من Restaurant POS.</div></div>@endforelse</div></section>
    @if ($articles->isNotEmpty())
        <section class="section container">
            <h2>{{ __('blogs::publication.latest') }}</h2>
            <div class="menu-grid">
                @foreach ($articles as $article)
                    <a class="dish" href="{{ route('tenant.blog.show', [app()->getLocale(), $article->slug]) }}">
                        <h3>{{ $article->title }}</h3>
                        <span class="price">{{ __('blogs::publication.more') }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
    <section class="channels"><div class="container channel-row"><div class="channel"><span class="channel-icon">⌂</span><div><strong>أكل في المطعم</strong><br><small>جلسة مريحة وخدمة أسرع</small></div></div><div class="channel"><span class="channel-icon">▣</span><div><strong>اطلب أونلاين</strong><br><small>منيو محدثة لحظة بلحظة</small></div></div><div class="channel"><span class="channel-icon">➜</span><div><strong>تيك أواي</strong><br><small>اطلب واستلم من الفرع</small></div></div><div class="channel"><span class="channel-icon">♨</span><div><strong>دليفري</strong><br><small>طلبك لحد باب البيت</small></div></div></div></section>
    <section class="section story" id="story"><div class="container story-grid"><img class="story-image" src="{{ $storyImage }}" alt="أجواء {{ $restaurantName }}"><div class="story-copy"><p class="eyebrow">حكايتنا</p><h2>{{ data_get($settings,'story_title','كل طبق عنده حكاية') }}</h2><div class="prose">{!! $homepage?->content ?: '<p>بدأنا بفكرة بسيطة: أكل صادق بطعم ثابت ومكونات نعرف مصدرها. بنحضّر كل طلب بعناية علشان كل زيارة تبقى تجربة تحب تكررها.</p>' !!}</div></div></div></section>
    @if (filled(data_get($settings, 'reservation_url')) || $reservationBranches->isNotEmpty())
    <section class="reservation" id="reservation">
        <div class="container">
            <h2>{{ data_get($settings, 'reservation_title') ?: __('tenant-site.reservation.title') }}</h2>
            <p>{{ data_get($settings, 'reservation_description') ?: __('tenant-site.reservation.description') }}</p>
            @if (filled(data_get($settings, 'reservation_url')))
                <a class="btn" href="{{ data_get($settings, 'reservation_url') }}">{{ data_get($settings, 'reservation_label') ?: __('tenant-site.reservation.submit') }}</a>
            @elseif ($reservationBranches->isNotEmpty())
                @include('tenant.reservation')
            @endif
        </div>
    </section>
    @endif
    <section class="section" id="branches"><div class="container"><div class="section-head"><div><p class="eyebrow">أقرب فرع ليك</p><h2>فروعنا ومواعيدنا</h2></div><p class="muted">{{ data_get($settings,'opening_hours','يوميًا من 9 صباحًا حتى 12 منتصف الليل') }}</p></div><div class="branch-grid">@forelse($branches as $branch)<article class="branch"><h3>{{ $branch->name }}</h3><p class="muted">{{ collect([$branch->street,$branch->city,$branch->state?->name])->filter()->join('، ') ?: 'العنوان متاح عند التواصل مع الفرع' }}</p>@if($branch->phone)<a href="tel:{{ $branch->phone }}">{{ $branch->phone }}</a>@endif</article>@empty<article class="branch">أضف الفروع من إعدادات الشركات لتظهر هنا.</article>@endforelse</div></div></section>
    @if($testimonials->isNotEmpty())<section class="section story"><div class="container"><div class="section-head"><div><p class="eyebrow">قالوا عننا</p><h2>تجارب ضيوفنا</h2></div></div><div class="testimonial-grid">@foreach($testimonials as $testimonial)<blockquote class="quote"><p>“{{ $testimonial['quote'] ?? '' }}”</p><h3>{{ $testimonial['name'] ?? '' }}</h3></blockquote>@endforeach</div></div></section>@endif
    @if ($pickupChannels->isNotEmpty())
        @include('tenant.pickup')
    @endif
</main>
<footer class="footer"><div class="container"><div class="footer-grid"><div><h2>{{ $restaurantName }}</h2><p>طعم حلو، وقت أحلى، وتجربة متكاملة من أول الطلب لآخر لقمة.</p></div><div><strong>روابط سريعة</strong><a href="#menu">المنيو</a><a href="#branches">الفروع</a><a href="#reservation">الحجز</a></div><div><strong>تواصل معنا</strong>@if($company?->phone)<a href="tel:{{ $company->phone }}">{{ $company->phone }}</a>@endif @if($company?->email)<a href="mailto:{{ $company->email }}">{{ $company->email }}</a>@endif</div></div><div class="copyright">© {{ now()->year }} {{ $restaurantName }} — جميع الحقوق محفوظة</div></div></footer>
<a class="btn floating-order" href="{{ data_get($settings,'primary_cta_url','#menu') }}">اطلب دلوقتي</a>
<script>document.querySelector('.menu-toggle')?.addEventListener('click',function(){const nav=document.querySelector('#site-nav');const open=nav.classList.toggle('is-open');this.setAttribute('aria-expanded',String(open))})</script>
</body></html>
