@php
    $seoTitle = trim($__env->yieldContent('title', 'DnrCodex | Software, Mobile App & Web Development Ahmedabad'));
    $seoDescription = trim($__env->yieldContent('meta_description', 'DnrCodex is an Ahmedabad-based software engineering and digital agency building scalable websites, Flutter mobile apps, custom CRM/ERP software, and SEO growth systems.'));
    $seoKeywords = trim($__env->yieldContent('meta_keywords', 'DnrCodex, IT company in Ahmedabad, software development company Ahmedabad, website development company Ahmedabad, Flutter mobile app developer India, Laravel web development, digital marketing SEO agency Ahmedabad, custom CRM ERP software Gujarat'));
    $seoRobots = trim($__env->yieldContent('meta_robots', 'index, follow'));
    $seoCanonical = trim($__env->yieldContent('canonical', url()->current()));
    $seoOgType = trim($__env->yieldContent('og_type', 'website'));
    $seoOgImage = trim($__env->yieldContent('og_image', asset('images/hero-workstation.jpg')));
@endphp

<!-- Primary SEO Meta Tags -->
<meta name="description" content="{{ $seoDescription }}">
<meta name="keywords" content="{{ $seoKeywords }}">
<meta name="robots" content="{{ $seoRobots }}">
<meta name="author" content="DnrCodex">
<meta name="theme-color" content="#040914">
<link rel="canonical" href="{{ $seoCanonical }}">

<!-- Open Graph / WhatsApp / LinkedIn / Facebook -->
<meta property="og:site_name" content="DnrCodex">
<meta property="og:type" content="{{ $seoOgType }}">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDescription }}">
<meta property="og:url" content="{{ $seoCanonical }}">
<meta property="og:image" content="{{ $seoOgImage }}">
<meta property="og:locale" content="en_IN">

<!-- Twitter / X Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDescription }}">
<meta name="twitter:image" content="{{ $seoOgImage }}">

<!-- Global Organization & LocalBusiness JSON-LD Schema -->
@php
    $orgSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        'name' => 'DnrCodex',
        'url' => url('/'),
        'logo' => asset('AdminCss/img/logo/logo.svg'),
        'image' => asset('images/hero-workstation.jpg'),
        'description' => 'Full-stack software engineering, Flutter mobile app development, Laravel & React web development, custom CRM/ERP, and Digital Marketing & SEO agency in Ahmedabad, Gujarat.',
        'telephone' => '+91-97370-80195',
        'email' => 'info@dnrcodex.in',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Nikol Naroda Road',
            'addressLocality' => 'Ahmedabad',
            'addressRegion' => 'Gujarat',
            'addressCountry' => 'IN',
        ],
        'areaServed' => ['Ahmedabad', 'Gujarat', 'India', 'Worldwide'],
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                'opens' => '09:30',
                'closes' => '19:00',
            ],
        ],
        'sameAs' => [
            'https://wa.me/919737080195',
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@stack('schema')
