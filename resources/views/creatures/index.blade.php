@extends('layouts.app')

@section('title', '個体を作成 - rep-breed')

@section('content')
  <header class="flex items-center p-4 bg-transparent">
    <a href="{{ route('creatures.index') }}"
      class="text-[#181511] dark:text-[#f8f7f6] flex size-12 shrink-0 items-center justify-center hover:bg-black/5 dark:hover:bg-white/5 rounded-full transition-colors"
      aria-label="戻る">
      <span class="material-symbols-outlined">arrow_back_ios_new</span>
    </a>

    <h2 class="text-[#181511] dark:text-[#f8f7f6] text-lg font-bold leading-tight tracking-tight flex-1 text-center pr-12">
      個体を作成
    </h2>
  </header>

  <main class="flex-1 px-4 pb-12">
    <div class="text-center mb-6">
      <h1 class="text-[#181511] dark:text-[#f8f7f6] text-[32px] font-bold leading-tight pt-4">新しい家族を迎える</h1>
      <p class="text-[#887a63] dark:text-[#c4b7a1] text-base font-normal leading-normal mt-2">カナヘビの情報を入力しましょう</p>
    </div>

    @if ($errors->any())
      <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
        <ul class="list-disc pl-5 space-y-1">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('creatures.store') }}">
      @csrf

      <div class="bg-white dark:bg-[#2d261a] rounded-xl shadow-sm border border-[#e5e2dc]/50 dark:border-white/5 p-6 space-y-6">
        {{-- 名前 --}}
        <div class="flex flex-col gap-2">
          <label class="text-[#181511] dark:text-[#f8f7f6] text-sm font-semibold tracking-wide ml-1" for="name">名前</label>
          <input
            id="name" name="name" value="{{ old('name') }}"
            class="form-input flex w-full rounded-xl text-[#181511] dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-[#e5e2dc] dark:border-[#4d4435] bg-background-light dark:bg-[#1f1a10] h-16 placeholder:text-[#887a63]/50 p-4 text-lg font-medium transition-all"
            placeholder="ニックネームを入力" type="text" required />
        </div>

        {{-- 学名 --}}
        <div class="flex flex-col gap-2">
          <label class="text-[#181511] dark:text-[#f8f7f6] text-sm font-semibold tracking-wide ml-1" for="scientific_name">学名</label>
          <input
            id="scientific_name" name="scientific_name"
            value="{{ old('scientific_name', 'Takydromus tachydromoides') }}"
            class="form-input flex w-full rounded-xl text-[#181511] dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-[#e5e2dc] dark:border-[#4d4435] bg-background-light dark:bg-[#1f1a10] h-14 placeholder:text-[#887a63]/50 p-4 text-base transition-all"
            type="text" />
        </div>

        {{-- 和名 --}}
        <div class="flex flex-col gap-2">
          <label class="text-[#181511] dark:text-[#f8f7f6] text-sm font-semibold tracking-wide ml-1" for="japanese_name">和名</label>
          <input
            id="japanese_name" name="japanese_name"
            value="{{ old('japanese_name', 'ニホンカナヘビ') }}"
            class="form-input flex w-full rounded-xl text-[#181511] dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-[#e5e2dc] dark:border-[#4d4435] bg-background-light dark:bg-[#1f1a10] h-14 placeholder:text-[#887a63]/50 p-4 text-base transition-all"
            type="text" />
        </div>

        {{-- 日付 --}}
        <div class="grid grid-cols-2 gap-4">
          <div class="flex flex-col gap-2">
            <label class="text-[#181511] dark:text-[#f8f7f6] text-sm font-semibold tracking-wide ml-1" for="birth_date">誕生日 (推定)</label>
            <div class="relative">
              <input
                id="birth_date" name="birth_date" value="{{ old('birth_date') }}"
                class="form-input flex w-full rounded-xl text-[#181511] dark:text-white border border-[#e5e2dc] dark:border-[#4d4435] bg-background-light dark:bg-[#1f1a10] h-14 p-4 text-sm transition-all appearance-none"
                type="date" />
              <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-primary pointer-events-none">calendar_today</span>
            </div>
          </div>

          <div class="flex flex-col gap-2">
            <label class="text-[#181511] dark:text-[#f8f7f6] text-sm font-semibold tracking-wide ml-1" for="arrival_date">お迎え日</label>
            <div class="relative">
              <input
                id="arrival_date" name="arrival_date" value="{{ old('arrival_date') }}"
                class="form-input flex w-full rounded-xl text-[#181511] dark:text-white border border-[#e5e2dc] dark:border-[#4d4435] bg-background-light dark:bg-[#1f1a10] h-14 p-4 text-sm transition-all appearance-none"
                type="date" />
              <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-primary pointer-events-none">home_pin</span>
            </div>
          </div>
        </div>

        {{-- 体重 --}}
        <div class="flex flex-col gap-2">
          <label class="text-[#181511] dark:text-[#f8f7f6] text-sm font-semibold tracking-wide ml-1" for="weight_g">現在の体重</label>
          <div class="relative flex items-center">
            <input
              id="weight_g" name="weight_g" value="{{ old('weight_g') }}"
              class="form-input flex w-full rounded-xl text-[#181511] dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 border border-[#e5e2dc] dark:border-[#4d4435] bg-background-light dark:bg-[#1f1a10] h-14 p-4 text-base transition-all"
              placeholder="0.0" step="0.01" type="number" inputmode="decimal" />
            <span class="absolute right-4 text-[#887a63] font-medium">g</span>
          </div>
        </div>
      </div>

      <div class="mt-10 space-y-4">
        <button type="submit"
          class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-5 rounded-xl text-lg shadow-md shadow-primary/20 transition-all active:scale-[0.98]">
          育成を始める
        </button>

        <a href="{{ route('home') }}"
          class="block w-full text-center py-3 text-[#887a63] dark:text-[#c4b7a1] font-medium text-base hover:bg-black/5 dark:hover:bg-white/5 rounded-xl transition-colors">
          戻る
        </a>
      </div>
    </form>
  </main>
@endsection
