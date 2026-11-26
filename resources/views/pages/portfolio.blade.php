@extends('layouts.main')
@section('content')
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12 flex-1">
    
    <div class="text-center max-w-2xl mx-auto space-y-2">
      <h1 class="text-3xl font-extrabold text-slate-900">Портфоліо проєктів</h1>
      <p class="text-sm text-slate-600">Приклади виконаних робіт для міжнародних та українських компаній</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      
      <!-- Project 1 -->
      <article class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
        <div>
          <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&q=80&w=800" alt="Fintech Platform" class="w-full h-52 object-cover">
          <div class="p-6 space-y-3">
            <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-xs font-extrabold">SaaS / Web App</span>
            <h2 class="text-xl font-bold text-slate-900">Fintech Analytics Dashboard</h2>
            <p class="text-xs text-slate-600 leading-relaxed">Панель фінансового аналізу реального часу для відстеження транзакцій та графіків продажів.</p>
            <div class="flex flex-wrap gap-1.5 pt-2">
              <span class="bg-slate-100 text-slate-600 text-[10px] px-2.5 py-1 rounded-md font-semibold">HTML5</span>
              <span class="bg-slate-100 text-slate-600 text-[10px] px-2.5 py-1 rounded-md font-semibold">Tailwind</span>
              <span class="bg-slate-100 text-slate-600 text-[10px] px-2.5 py-1 rounded-md font-semibold">ChartJS</span>
            </div>
          </div>
        </div>
        <div class="px-6 pb-6 pt-0 text-xs font-bold text-slate-400">
          Клієнт: PayStream Corp (2024)
        </div>
      </article>

      <!-- Project 2 -->
      <article class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
        <div>
          <img src="https://images.unsplash.com/photo-1556742049-0a67e512411b?auto=format&fit=crop&q=80&w=800" alt="E-Commerce Store" class="w-full h-52 object-cover">
          <div class="p-6 space-y-3">
            <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-xs font-extrabold">E-Commerce</span>
            <h2 class="text-xl font-bold text-slate-900">Nordic Store Platform</h2>
            <p class="text-xs text-slate-600 leading-relaxed">Онлайн-каталог товарів із фільтрацією та адаптивними сторінками оформлення замовлення.</p>
            <div class="flex flex-wrap gap-1.5 pt-2">
              <span class="bg-slate-100 text-slate-600 text-[10px] px-2.5 py-1 rounded-md font-semibold">HTML5</span>
              <span class="bg-slate-100 text-slate-600 text-[10px] px-2.5 py-1 rounded-md font-semibold">Tailwind</span>
              <span class="bg-slate-100 text-slate-600 text-[10px] px-2.5 py-1 rounded-md font-semibold">E-Commerce</span>
            </div>
          </div>
        </div>
        <div class="px-6 pb-6 pt-0 text-xs font-bold text-slate-400">
          Клієнт: Nordic Trade (2023)
        </div>
      </article>

      <!-- Project 3 -->
      <article class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
        <div>
          <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&q=80&w=800" alt="AI Platform" class="w-full h-52 object-cover">
          <div class="p-6 space-y-3">
            <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-xs font-extrabold">Landing Page</span>
            <h2 class="text-xl font-bold text-slate-900">AI Content Landing</h2>
            <p class="text-xs text-slate-600 leading-relaxed">Висококонверсійний промо-сайт для стартапу штучного інтелекту з швидким завантаженням.</p>
            <div class="flex flex-wrap gap-1.5 pt-2">
              <span class="bg-slate-100 text-slate-600 text-[10px] px-2.5 py-1 rounded-md font-semibold">HTML5</span>
              <span class="bg-slate-100 text-slate-600 text-[10px] px-2.5 py-1 rounded-md font-semibold">SEO</span>
              <span class="bg-slate-100 text-slate-600 text-[10px] px-2.5 py-1 rounded-md font-semibold">Tailwind</span>
            </div>
          </div>
        </div>
        <div class="px-6 pb-6 pt-0 text-xs font-bold text-slate-400">
          Клієнт: ContentFly (2024)
        </div>
      </article>

    </div>

  </main>
  @endsection