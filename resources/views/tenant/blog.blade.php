<!doctype html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $post->getTranslation('meta_title', $locale, false) ?: $post->title }}</title>
    <meta name="description" content="{{ $post->getTranslation('meta_description', $locale, false) ?: str(strip_tags($post->content))->limit(155) }}">
    <link rel="canonical" href="{{ route('tenant.blog.show', [$locale, $post->slug]) }}">
    <style>
        body{margin:0;background:#fffdf8;color:#17201d;font:1.08rem/1.9 Tahoma,Arial,sans-serif}
        main{width:min(780px,90%);margin:3rem auto 6rem}h1{font-size:clamp(2rem,6vw,3.5rem);line-height:1.3;margin:.6em 0}
        img{width:100%;height:auto;border-radius:1rem}a{color:#285c46}small{display:block;margin-block:2rem;color:#64736c}
        article{overflow-wrap:anywhere}article img{width:auto;max-width:100%}.cta{display:inline-block;background:#20513e;color:white;padding:.75rem 2rem;border-radius:2rem;text-decoration:none;margin-top:2rem}
    </style>
</head>
<body><main>
    <a href="{{ route('tenant.home') }}">{{ __('blogs::publication.home') }}</a>
    <small>{{ ($post->published_at ?? $post->created_at)->translatedFormat('j F Y') }} · {{ $post->reading_time }}</small>
    <h1>{{ $post->title }}</h1>
    <p>{{ $post->getTranslation('sub_title', $locale, false) }}</p>
    @if ($post->image_banner_url)
        <img src="{{ $post->image_banner_url }}" alt="{{ $post->title }}">
    @endif
    <article>{!! $post->renderedContent($locale) !!}</article>
    @if ($url = $post->campaignUrl())
        <a class="cta" href="{{ $url }}">{{ __('blogs::publication.open') }}</a>
    @endif
</main></body>
</html>
