@extends('layouts.main')
@section('content')
  <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12 flex-1">
    
    <div class="bg-white rounded-3xl p-8 sm:p-12 border border-slate-200 shadow-sm space-y-6">
      <span class="text-xs font-bold uppercase tracking-wider text-blue-600 bg-blue-50 px-3 py-1 rounded-full">Про мене</span>
      <h1 class="text-3xl font-extrabold text-slate-900">Професійний шлях та філософія розробки</h1>
      <p class="text-slate-600 text-base leading-relaxed">
        Понад 7 років я займаюся розробкою сайтів та веб-додатків. Моя мета — створювати чистий, зрозумілий та швидкодіючий код, який вирішує реальні бізнес-завдання замовника.
      </p>
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 border-t border-slate-100 text-xs">
        <div>
          <span class="text-slate-400 block font-semibold">Локація:</span>
          <span class="font-bold text-slate-800">Київ, Україна (Remote)</span>
        </div>
        <div>
          <span class="text-slate-400 block font-semibold">Спеціалізація:</span>
          <span class="font-bold text-slate-800">HTML5, CSS3, Tailwind, JS</span>
        </div>
        <div>
          <span class="text-slate-400 block font-semibold">Мови:</span>
          <span class="font-bold text-slate-800">Українська, Англійська (B2)</span>
        </div>
      </div>
    </div>

    <section class="space-y-6">
      <h2 class="text-2xl font-extrabold text-slate-900">Професійні Навички</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-2">
          <div class="flex justify-between text-sm font-bold">
            <span class="text-slate-800">HTML5 / Semantic Markup</span>
            <span class="text-blue-600">98%</span>
          </div>
          <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full bg-blue-600 rounded-full" style="width: 98%"></div>
          </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-2">
          <div class="flex justify-between text-sm font-bold">
            <span class="text-slate-800">CSS3 / Tailwind CSS</span>
            <span class="text-blue-600">95%</span>
          </div>
          <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full bg-blue-600 rounded-full" style="width: 95%"></div>
          </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-2">
          <div class="flex justify-between text-sm font-bold">
            <span class="text-slate-800">Vanilla JavaScript / DOM API</span>
            <span class="text-blue-600">90%</span>
          </div>
          <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full bg-blue-600 rounded-full" style="width: 90%"></div>
          </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 space-y-2">
          <div class="flex justify-between text-sm font-bold">
            <span class="text-slate-800">Responsive Web Design</span>
            <span class="text-blue-600">99%</span>
          </div>
          <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full bg-blue-600 rounded-full" style="width: 99%"></div>
          </div>
        </div>

      </div>
    </section>

    <section class="space-y-6">
      <h2 class="text-2xl font-extrabold text-slate-900">Досвід роботи</h2>
      <div class="relative border-l-2 border-blue-200 ml-4 space-y-8 pl-6 py-2">
        
        <div class="relative">
          <div class="absolute -left-[31px] top-1.5 w-4 h-4 rounded-full bg-blue-600 border-4 border-white"></div>
          <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-2">
            <span class="text-xs font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-full">2022 — Дотепер</span>
            <h3 class="text-lg font-bold text-slate-900 pt-2">Senior Lead Developer</h3>
            <p class="text-xs font-semibold text-slate-500">Global Tech Solutions</p>
            <p class="text-sm text-slate-600 pt-1">Керівництво розробкою веб-інтерфейсів, оптимізація швидкодії веб-ресурсів.</p>
          </div>
        </div>

        <div class="relative">
          <div class="absolute -left-[31px] top-1.5 w-4 h-4 rounded-full bg-blue-600 border-4 border-white"></div>
          <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-2">
            <span class="text-xs font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-full">2019 — 2022</span>
            <h3 class="text-lg font-bold text-slate-900 pt-2">Middle Frontend Developer</h3>
            <p class="text-xs font-semibold text-slate-500">Digital Wave Studio</p>
            <p class="text-sm text-slate-600 pt-1">Створення понад 30 корпоративних сайтів та адаптивних веб-сторінок.</p>
          </div>
        </div>

      </div>
    </section>

  </main>
@endsection