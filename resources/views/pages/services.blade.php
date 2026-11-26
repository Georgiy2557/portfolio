@extends('layouts.main')
@section('content')
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12 flex-1">
    
    <div class="text-center max-w-2xl mx-auto space-y-2">
      <h1 class="text-3xl font-extrabold text-slate-900">Послуги та Вартість</h1>
      <p class="text-sm text-slate-600">Прозорі ціни та зрозумілі терміни виконання</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      
      <!-- Service 1 -->
      <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm flex flex-col justify-between space-y-6">
        <div class="space-y-4">
          <span class="text-xs font-bold uppercase tracking-wider text-blue-600 bg-blue-50 px-3 py-1 rounded-full">Старт</span>
          <h2 class="text-2xl font-bold text-slate-900">Сайт-візитка</h2>
          <p class="text-3xl font-extrabold text-slate-900">$450</p>
          <p class="text-sm text-slate-600 leading-relaxed">Ідеально для швидкого старту в інтернеті. Багатосторінковий статичний HTML-сайт.</p>
          <ul class="space-y-2 text-xs text-slate-600 pt-2 border-t border-slate-100">
            <li class="flex items-center space-x-2"><span class="text-emerald-500 font-bold">✓</span><span>До 5 статичних HTML сторінок</span></li>
            <li class="flex items-center space-x-2"><span class="text-emerald-500 font-bold">✓</span><span>100% Адаптивність під мобільні</span></li>
            <li class="flex items-center space-x-2"><span class="text-emerald-500 font-bold">✓</span><span>Форма зворотного зв'язку</span></li>
            <li class="flex items-center space-x-2"><span class="text-emerald-500 font-bold">✓</span><span>Термін: 3-5 днів</span></li>
          </ul>
        </div>
        <a href="contact.html" class="w-full text-center py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm transition">
          Замовити
        </a>
      </div>

      <!-- Service 2 -->
      <div class="bg-white p-8 rounded-3xl border-2 border-blue-600 shadow-xl flex flex-col justify-between space-y-6 relative">
        <span class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-blue-600 text-white text-[10px] uppercase tracking-widest font-extrabold px-3 py-1 rounded-full">Популярно</span>
        <div class="space-y-4">
          <span class="text-xs font-bold uppercase tracking-wider text-blue-600 bg-blue-50 px-3 py-1 rounded-full">Бізнес</span>
          <h2 class="text-2xl font-bold text-slate-900">Продаючий Лендінг</h2>
          <p class="text-3xl font-extrabold text-slate-900">$700</p>
          <p class="text-sm text-slate-600 leading-relaxed">Односторінковий сайт з високою конверсією для конкретного товару чи послуги.</p>
          <ul class="space-y-2 text-xs text-slate-600 pt-2 border-t border-slate-100">
            <li class="flex items-center space-x-2"><span class="text-emerald-500 font-bold">✓</span><span>Унікальний дизайн та копірайтинг</span></li>
            <li class="flex items-center space-x-2"><span class="text-emerald-500 font-bold">✓</span><span>SEO-оптимізація та мета-теги</span></li>
            <li class="flex items-center space-x-2"><span class="text-emerald-500 font-bold">✓</span><span>Інтеграція з Telegram / Email</span></li>
            <li class="flex items-center space-x-2"><span class="text-emerald-500 font-bold">✓</span><span>Термін: 5-7 днів</span></li>
          </ul>
        </div>
        <a href="contact.html" class="w-full text-center py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm transition shadow-md shadow-blue-500/20">
          Замовити
        </a>
      </div>

      <!-- Service 3 -->
      <div class="bg-white p-8 rounded-3xl border border-slate-200 shadow-sm flex flex-col justify-between space-y-6">
        <div class="space-y-4">
          <span class="text-xs font-bold uppercase tracking-wider text-blue-600 bg-blue-50 px-3 py-1 rounded-full">Кастом</span>
          <h2 class="text-2xl font-bold text-slate-900">Веб-додаток</h2>
          <p class="text-3xl font-extrabold text-slate-900">від $1200</p>
          <p class="text-sm text-slate-600 leading-relaxed">Складні системи з кастомною логікою, БД та особистими кабінетами.</p>
          <ul class="space-y-2 text-xs text-slate-600 pt-2 border-t border-slate-100">
            <li class="flex items-center space-x-2"><span class="text-emerald-500 font-bold">✓</span><span>Індивідуальна архітектура</span></li>
            <li class="flex items-center space-x-2"><span class="text-emerald-500 font-bold">✓</span><span>Інтеграція API та платіжних систем</span></li>
            <li class="flex items-center space-x-2"><span class="text-emerald-500 font-bold">✓</span><span>Панель адміністратора</span></li>
            <li class="flex items-center space-x-2"><span class="text-emerald-500 font-bold">✓</span><span>Термін: від 14 днів</span></li>
          </ul>
        </div>
        <a href="contact.html" class="w-full text-center py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm transition">
          Замовити
        </a>
      </div>

    </div>

    <section class="space-y-6 pt-6">
      <h2 class="text-2xl font-extrabold text-slate-900 text-center">Часті запитання (FAQ)</h2>
      <div class="max-w-3xl mx-auto space-y-4">
        
        <details class="bg-white rounded-2xl p-5 border border-slate-200 cursor-pointer group">
          <summary class="font-bold text-slate-900 flex justify-between items-center">
            <span>Які терміни розробки сайту-візитки?</span>
            <span class="text-blue-600 group-open:rotate-180 transition-transform">▼</span>
          </summary>
          <p class="text-sm text-slate-600 mt-3 leading-relaxed">
            Зазвичай розробка класичного сайту-візитки на 3-5 HTML-сторінок займає від 3 до 5 робочих днів після узгодження матеріалів.
          </p>
        </details>

        <details class="bg-white rounded-2xl p-5 border border-slate-200 cursor-pointer group">
          <summary class="font-bold text-slate-900 flex justify-between items-center">
            <span>Чи потрібне хостинг-обслуговування для статичного сайту?</span>
            <span class="text-blue-600 group-open:rotate-180 transition-transform">▼</span>
          </summary>
          <p class="text-sm text-slate-600 mt-3 leading-relaxed">
            Статичний HTML-сайт вимагає мінімальних ресурсів хостингу і може безкоштовно або дуже дешево розміщуватися на будь-якому сервері (наприклад, GitHub Pages, Netlify або стандартний cPanel хостинг).
          </p>
        </details>

        <details class="bg-white rounded-2xl p-5 border border-slate-200 cursor-pointer group">
          <summary class="font-bold text-slate-900 flex justify-between items-center">
            <span>Чи буде сайт відображатися коректно на смартфонах?</span>
            <span class="text-blue-600 group-open:rotate-180 transition-transform">▼</span>
          </summary>
          <p class="text-sm text-slate-600 mt-3 leading-relaxed">
            Так, усі сторінки розробляються за принципом Mobile-First з використанням сучасного фреймворку Tailwind CSS.
          </p>
        </details>

      </div>
    </section>

  </main>
@endsection