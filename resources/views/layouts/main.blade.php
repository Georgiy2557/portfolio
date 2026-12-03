<!DOCTYPE html>
<html lang="uk" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Олексій Коваленко | {{$page_title}}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col justify-between antialiased">

  <header class="bg-white/90 border-b border-slate-200 sticky top-0 z-50 backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
      <a href="/" class="flex items-center space-x-3">
        <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white font-bold text-xl shadow-md shadow-blue-500/20">
          О
        </div>
        <div>
          <span class="text-base font-bold text-slate-900 block leading-none">Олексій Коваленко</span>
          <span class="text-xs text-blue-600 font-medium">Full-Stack Розробник</span>
        </div>
      </a>

      <nav class="hidden md:flex items-center space-x-1 bg-slate-100 p-1.5 rounded-2xl border border-slate-200">
        <a href="{{route('home')}}" class="px-4 py-2 rounded-xl text-sm font-bold bg-white text-blue-600 shadow-sm">Головна</a>
        <a href="{{route('about')}}" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:text-slate-900 hover:bg-white/50 transition">Про мене</a>
        <a href="{{route('services')}}" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:text-slate-900 hover:bg-white/50 transition">Послуги</a>
        <a href="{{route('portfolio')}}" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:text-slate-900 hover:bg-white/50 transition">Портфоліо</a>
        <a href="{{route('contact')}}" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:text-slate-900 hover:bg-white/50 transition">Контакти</a>
      </nav>

      <a href="/contact" class="px-4 py-2.5 rounded-xl bg-blue-600 text-white text-xs sm:text-sm font-bold hover:bg-blue-700 transition shadow-md shadow-blue-500/20">
        Зв'язатися
      </a>
    </div>
  </header>
    @yield('content')
  <footer class="bg-white border-t border-slate-200 py-8 mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
      <p>© 2026 Олексій Коваленко. сайт-візитка.</p>
      <div class="flex space-x-4 font-semibold">
        <a href="{{route('home')}}" class="hover:text-blue-600">Головна</a>
        <a href="{{route('about')}}" class="hover:text-blue-600">Про мене</a>
        <a href="{{route('services')}}" class="hover:text-blue-600">Послуги</a>
        <a href="{{route('portfolio')}}" class="hover:text-blue-600">Портфоліо</a>
        <a href="{{route('contact')}}" class="hover:text-blue-600">Контакти</a>
      </div>
    </div>
  </footer>

</body>
</html>