@extends('layouts.main')
@section('content')
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12 flex-1">
    
    <div class="text-center max-w-2xl mx-auto space-y-2">
      <h1 class="text-3xl font-extrabold text-slate-900">Контакти</h1>
      <p class="text-sm text-slate-600">Надішліть мені повідомлення для обговорення вашого проєкту</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      
      <!-- Contact details -->
      <div class="lg:col-span-5 bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
        <h2 class="text-xl font-bold text-slate-900 border-b border-slate-100 pb-4">Контактна інформація</h2>
        
        <div class="space-y-4 text-sm">
          <div>
            <span class="text-xs text-slate-400 block font-semibold">Email:</span>
            <a href="mailto:oleksiy.dev@example.com" class="font-bold text-blue-600 hover:underline">oleksiy.dev@example.com</a>
          </div>
          
          <div>
            <span class="text-xs text-slate-400 block font-semibold">Телефон:</span>
            <a href="tel:+380671234567" class="font-bold text-slate-900 hover:underline">+380 67 123 4567</a>
          </div>

          <div>
            <span class="text-xs text-slate-400 block font-semibold">Telegram:</span>
            <span class="font-bold text-blue-600">@oleksiy_tech</span>
          </div>

          <div>
            <span class="text-xs text-slate-400 block font-semibold">Локація:</span>
            <span class="font-bold text-slate-800">Київ, Україна</span>
          </div>
        </div>

        <div class="pt-4 border-t border-slate-100 text-xs text-slate-500">
          Графік роботи: Пн — Пт, 09:00 — 18:00
        </div>
      </div>

      <!-- Pure HTML Contact form -->
      <div class="lg:col-span-7 bg-white p-8 rounded-3xl border border-slate-200 shadow-md">
       <form id="contactForm" action="{{ route('contact.send') }}" method="POST" class="space-y-4">
          @csrf
          <div>
            <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Ваше ім'я *</label>
            <input type="text" id="name" name="name" required placeholder="Олександр Сергієнко" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>

          <div>
            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Ваш Email *</label>
            <input type="email" id="email" name="email" required placeholder="example@domain.com" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
          </div>

          <div>
            <label for="message" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Повідомлення *</label>
            <textarea id="message" name="message" rows="5" required placeholder="Опишіть завдання або поставте запитання..." class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
          </div>

          <div id="formResponse"></div>

          <button type="submit" class="w-full py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/20 transition">
            Надіслати повідомлення
          </button>
        </form>
      </div>

    </div>

  </main>
  <script>

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('contactForm');
    const response = document.getElementById('formResponse');
    const submitButton = form.querySelector('button[type="submit"]');

    form.addEventListener('submit', async function (e) {

        e.preventDefault();

        submitButton.disabled = true;
        submitButton.textContent = 'Надсилання...';

        response.className = 'hidden';

        try {
            const csrfToken = form.querySelector('input[name="_token"]').value;
            
            const result = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: new FormData(form),
                redirect: 'follow'
            });

            const contentType = result.headers.get('content-type') || '';

            if (!contentType.includes('application/json')) {
                throw new Error(
                    `Сервер повернув не JSON. HTTP ${result.status}. URL: ${result.url}`
                );
            }

            const data = await result.json();

            if (!result.ok) {
                throw new Error(data.message || 'Помилка відправлення повідомлення.');
            }

            response.textContent = data.message;
            response.className = 'text-sm font-semibold text-green-600';

            form.reset();

        } catch (error) {

            response.textContent = error.message;
            response.className = 'text-sm font-semibold text-red-600';

        } finally {

            submitButton.disabled = false;
            submitButton.textContent = 'Надіслати повідомлення';

        }

    });

});

</script>
@endsection