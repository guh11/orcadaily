<!DOCTYPE html>
<html lang="id">

<head>
  <script>document.documentElement.classList.add('js')</script>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Orca Daily') — Orca Daily</title>
  <meta name="description" content="@yield('description', 'Frozen food dan lauk siap masak Orca Daily.')">
  <meta name="theme-color" content="#0c6b58">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('asset/css/vendor/bootstrap.min.css') }}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="{{ asset('asset/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('asset/css/orca-store.css') }}">
  @stack('styles')
</head>

<body>
  <a class="skip-link" href="#main">Langsung ke konten</a>

  @include('partials.customer-header')

  <main id="main">
    @yield('content')
  </main>

  @include('partials.customer-footer')

  <script src="{{ asset('asset/js/vendor/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('asset/js/main.js') }}"></script>
  <script src="{{ asset('asset/js/orca-store.js') }}"></script>
  @stack('scripts')
</body>

</html>
