<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Orca Daily') — Orca Daily Batam</title>
  <meta name="description" content="@yield('description', 'UMKM Lauk & Makanan Frozen Food Praktis di Batam. Siap masak dalam 5 menit, 100% halal & tanpa pengawet.')">
  <meta name="theme-color" content="#0F5132">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="cart-sync-url" content="{{ route('cart.sync') }}">
  <link rel="icon" type="image/jpeg" href="{{ asset('asset/img/LOGO ORCA DAILY.jpg') }}">

  @if (request()->routeIs('orders.*'))
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/bootstrap.min.css') }}">
    <style>
      :root {
        --bs-primary: #0F5132;
        --bs-primary-rgb: 15, 81, 50;
      }
      .btn-primary {
        --bs-btn-bg: #0F5132;
        --bs-btn-border-color: #0F5132;
        --bs-btn-hover-bg: #0B3B24;
        --bs-btn-hover-border-color: #0B3B24;
        --bs-btn-active-bg: #0B3B24;
        --bs-btn-active-border-color: #0B3B24;
      }
    </style>
  @endif

  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'primary': '#0F5132',
            'on-primary': '#FFFFFF',
            'primary-dark': '#0B3B24',
            'on-primary-dark': '#FFFFFF',
            'primary-container': '#E8F5EE',
            'on-primary-container': '#0F5132',
            'frost-mint': '#CFEFE0',
            'on-frost-mint': '#0B3B24',
            'ice-white': '#F4FBF8',
            'on-ice-white': '#1F2937',
            'lime-fresh': '#B8F26B',
            'on-lime-fresh': '#0B3B24',
            'cream': '#FFF8EC',
            'on-cream': '#1F2937',
            'secondary': '#2D6A48',
            'on-secondary': '#FFFFFF',
            'secondary-container': '#E8F5EE',
            'on-secondary-container': '#0F5132',
            'promo-accent': '#E65540',
            'on-promo-accent': '#FFFFFF',
            'promo-container': '#FFEDEA',
            'on-promo-container': '#8E1408',
            'surface': '#F4FBF8',
            'on-surface': '#1F2937',
            'on-surface-variant': '#4B5563',
            'surface-container-lowest': '#FFFFFF',
            'surface-container-low': '#E8F5EE',
            'surface-container': '#CFEFE0',
            'surface-container-high': '#DCE5DB',
            'outline': '#9CA3AF',
            'outline-variant': '#E5E7EB',
            'star': '#B45309',
            'success': '#0F5132',
            'on-success': '#FFFFFF',
            'warning': '#B45309',
            'on-warning': '#FFFFFF',
            'warning-container': '#FEF3C7',
            'on-warning-container': '#78350F',
            'error': '#BA1A1A',
            'on-error': '#FFFFFF',
          },
          borderRadius: {
            'sm': '4px',
            'DEFAULT': '8px',
            'md': '12px',
            'lg': '16px',
            'xl': '20px',
            'full': '9999px',
          },
          spacing: {
            'gutter-xs': '4px',
            'gutter-sm': '8px',
            'gutter-md': '16px',
            'gutter-lg': '24px',
            'gutter-xl': '32px',
            'section': '48px',
            'page-margin': '24px',
          },
          fontFamily: {
            'display': ['"Bricolage Grotesque"', 'sans-serif'],
            'headline': ['"Bricolage Grotesque"', 'sans-serif'],
            'title': ['"Plus Jakarta Sans"', 'sans-serif'],
            'body': ['"Plus Jakarta Sans"', 'sans-serif'],
            'label': ['"Plus Jakarta Sans"', 'sans-serif'],
            'mono': ['"Spline Sans Mono"', 'monospace'],
          },
          fontSize: {
            'display-lg': ['56px', { lineHeight: '60px', letterSpacing: '-1.5px', fontWeight: '800' }],
            'display-lg-mobile': ['32px', { lineHeight: '36px', letterSpacing: '-0.5px', fontWeight: '800' }],
            'headline-lg': ['36px', { lineHeight: '42px', letterSpacing: '-0.5px', fontWeight: '800' }],
            'headline-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.25px', fontWeight: '800' }],
            'headline-md': ['24px', { lineHeight: '30px', letterSpacing: '-0.25px', fontWeight: '700' }],
            'title-lg': ['18px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '700' }],
            'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
            'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
            'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
            'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
            'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '600' }],
            'label-sm': ['11px', { lineHeight: '14px', letterSpacing: '0.3px', fontWeight: '600' }],
            'mono-md': ['14px', { lineHeight: '20px', letterSpacing: '0.5px', fontWeight: '600' }],
          },
          transitionDuration: {
            'state-change': '150ms',
            'surface-enter': '250ms',
          },
        },
      },
    };
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Spline+Sans+Mono:wght@500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="{{ asset('asset/css/orca-store.css') }}">
  @stack('styles')
</head>
<body class="bg-surface text-on-surface font-body antialiased overflow-x-hidden">
  <div class="min-h-screen flex flex-col">
    @include('partials.customer-header')

    @if (request()->routeIs('orders.*'))
      <main class="container py-5 flex-1">
        @yield('content')
      </main>
    @else
      @yield('content')
    @endif

    @include('partials.customer-footer')
  </div>

  <script src="{{ asset('asset/js/orca-store.js') }}"></script>
  @stack('scripts')
</body>
</html>
