@extends('layouts.main')
@section('content')
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-16 flex-1">
    <section class="bg-gradient-to-br from-slate-900 via-slate-800 to-indigo-950 text-white rounded-3xl p-8 sm:p-12 lg:p-16 shadow-2xl relative overflow-hidden">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
        <div class="lg:col-span-7 space-y-6">
          <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-300 text-xs font-semibold">
            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
            <span>Доступний для нових проєктів</span>
          </div>
          <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
            Створюю якісні веб-сайти та сервіси для вашого бізнесу
          </h1>
          <p class="text-slate-300 text-base sm:text-lg leading-relaxed">
            Вітаю! Я Олексій — Full-Stack розробник із 7+ роками досвіду. Розробляю надійні, швидкі та зручні сайти від ідеї до готового запуску.
          </p>
          <div class="flex flex-wrap gap-4 pt-2">
            <a href="portfolio.html" class="px-6 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-sm shadow-lg shadow-blue-600/30 transition">
              Дивитись роботи
            </a>
            <a href="services.html" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/20 font-bold text-sm backdrop-blur-md transition">
              Послуги та ціни
            </a>
          </div>
        </div>
        <div class="lg:col-span-5 flex justify-center">
          <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=600" alt="Олексій Коваленко" class="w-72 h-80 sm:w-80 sm:h-96 object-cover rounded-3xl shadow-2xl border-2 border-white/20">
        </div>
      </div>
    </section>

    <section class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
      <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm text-center">
        <p class="text-3xl sm:text-4xl font-extrabold text-blue-600">7+</p>
        <p class="text-xs sm:text-sm font-semibold text-slate-600 mt-2">Років досвіду</p>
      </div>
      <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm text-center">
        <p class="text-3xl sm:text-4xl font-extrabold text-blue-600">65+</p>
        <p class="text-xs sm:text-sm font-semibold text-slate-600 mt-2">Завершених проєктів</p>
      </div>
      <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm text-center">
        <p class="text-3xl sm:text-4xl font-extrabold text-blue-600">100%</p>
        <p class="text-xs sm:text-sm font-semibold text-slate-600 mt-2">Дотримання дедлайнів</p>
      </div>
      <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm text-center">
        <p class="text-3xl sm:text-4xl font-extrabold text-blue-600">99%</p>
        <p class="text-xs sm:text-sm font-semibold text-slate-600 mt-2">Задоволених клієнтів</p>
      </div>
    </section>

    <section class="space-y-6">
      <div class="text-center max-w-xl mx-auto space-y-2">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Основні напрямки</h2>
        <p class="text-sm text-slate-600">Оберіть послугу під ваші потреби</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
          <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 font-bold text-xl">💻</div>
          <h3 class="text-xl font-bold text-slate-900">Сайт-візитка / Лендінг</h3>
          <p class="text-sm text-slate-600">Швидкий, адаптивний HTML-сайт для презентації вашого бізнесу чи особистого бренду.</p>
          <a href="services.html" class="inline-block text-xs font-bold text-blue-600 hover:underline">Детальніше про послугу →</a>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
          <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 font-bold text-xl">⚡</div>
          <h3 class="text-xl font-bold text-slate-900">Веб-додатки та SaaS</h3>
          <p class="text-sm text-slate-600">Розробка складних інтерактивних систем, кабінетів користувача та інтеграцій.</p>
          <a href="services.html" class="inline-block text-xs font-bold text-blue-600 hover:underline">Детальніше про послугу →</a>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
          <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-600 font-bold text-xl">🛠</div>
          <h3 class="text-xl font-bold text-slate-900">Оптимізація та Аудит</h3>
          <p class="text-sm text-slate-600">Прискорення завантаження вже існуючого сайту, виправлення помилок та рефакторинг.</p>
          <a href="services.html" class="inline-block text-xs font-bold text-blue-600 hover:underline">Детальніше про послугу →</a>
        </div>
      </div>
    </section>
  </main>
@endsection