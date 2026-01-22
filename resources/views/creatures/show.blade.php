@extends('layouts.app')

@section('title', ($creature->name ?? '個体詳細') . ' - rep-breed')

@php
  // お迎えからの日数（arrival_date があれば計算）
  $daysSinceArrival = null;
  if (!empty($creature->arrival_date)) {
      $daysSinceArrival = \Illuminate\Support\Carbon::parse($creature->arrival_date)
          ->startOfDay()
          ->diffInDays(now()->startOfDay());
  }

  // 表示用（体重）
  $weightText = $creature->weight_g !== null ? number_format((float) $creature->weight_g, 1) : null;

  // もし学名が空なら和名をサブに出す（好みで）
  $subtitle = $creature->scientific_name ?: ($creature->japanese_name ?: '');
@endphp

@section('content')
  <div class="relative flex h-auto min-h-screen w-full flex-col overflow-x-hidden pb-10">
    {{-- TopAppBar --}}
    <div class="flex items-center bg-transparent p-4 pb-2 justify-between sticky top-0 z-10 backdrop-blur-md">
      <a href="{{ route('creatures.index') }}"
        class="text-[#181511] dark:text-white flex size-12 shrink-0 items-center justify-center cursor-pointer hover:bg-black/5 dark:hover:bg-white/5 rounded-full transition-colors"
        aria-label="戻る">
        <span class="material-symbols-outlined text-2xl">arrow_back_ios_new</span>
      </a>

      <h2 class="text-[#181511] dark:text-white text-lg font-bold leading-tight tracking-[-0.015em] flex-1 text-center">
        個体詳細
      </h2>

      <div class="flex w-12 items-center justify-end">
        {{-- とりあえず編集リンク（将来 edit 作るならここを差し替え） --}}
        <a href="{{ route('creatures.index') }}"
          class="flex size-12 items-center justify-center rounded-full hover:bg-black/5 dark:hover:bg-white/5 transition-colors"
          aria-label="メニュー">
          <span class="material-symbols-outlined text-2xl">more_horiz</span>
        </a>
      </div>
    </div>

    {{-- Hero --}}
    <div class="relative flex flex-col items-center justify-center pt-4 px-4 overflow-hidden">
      <div class="absolute inset-0 soft-glow pointer-events-none"></div>
      <div class="w-full max-w-[300px] aspect-square relative flex items-center justify-center">
        <div class="w-48 h-48 bg-primary/10 rounded-full flex items-center justify-center animate-pulse">
          <span class="material-symbols-outlined text-[120px] text-primary/40 select-none">pet_supplies</span>
        </div>
      </div>
    </div>

    {{-- Identity --}}
    <div class="flex flex-col items-center">
      <h1 class="text-[#181511] dark:text-white tracking-tight text-[36px] font-bold leading-tight px-4 text-center pt-2">
        {{ $creature->name }}
      </h1>

      @if ($subtitle)
        <p class="text-primary font-medium text-sm italic leading-normal pb-4 pt-1 px-4 text-center opacity-80">
          {{ $subtitle }}
        </p>
      @else
        <div class="pb-4"></div>
      @endif
    </div>

    {{-- Growth & Bond（ここは今は固定でOK。後でゲームロジックと連動） --}}
    <div class="px-4 py-2 flex flex-col gap-4">
      <div class="bg-card-light dark:bg-card-dark p-6 rounded-xl shadow-sm border border-primary/5">
        <div class="flex justify-between items-end mb-3">
          <h3 class="text-[#181511] dark:text-white text-md font-bold leading-tight tracking-tight">成長の様子</h3>
          <span class="text-primary text-sm font-bold">すくすく期</span>
        </div>

        <div class="flex gap-1.5 h-3 w-full">
          <div class="flex-1 bg-primary rounded-full"></div>
          <div class="flex-1 bg-primary rounded-full"></div>
          <div class="flex-1 bg-primary rounded-full"></div>
          <div class="flex-1 bg-primary/20 dark:bg-primary/10 rounded-full"></div>
          <div class="flex-1 bg-primary/20 dark:bg-primary/10 rounded-full"></div>
        </div>

        <div class="mt-6 flex items-center justify-between">
          <div class="flex flex-col">
            <span class="text-xs text-[#887a63] dark:text-stone-400 font-medium">キズナレベル</span>
            <div class="flex gap-1 mt-1">
              <span class="material-symbols-outlined text-primary text-[20px]"
                style="font-variation-settings: 'FILL' 1">favorite</span>
              <span class="material-symbols-outlined text-primary text-[20px]"
                style="font-variation-settings: 'FILL' 1">favorite</span>
              <span class="material-symbols-outlined text-primary text-[20px]"
                style="font-variation-settings: 'FILL' 1">favorite</span>
              <span class="material-symbols-outlined text-primary/30 text-[20px]">favorite</span>
              <span class="material-symbols-outlined text-primary/30 text-[20px]">favorite</span>
            </div>
          </div>
          <div class="text-right">
            <span class="text-[24px] font-bold text-[#181511] dark:text-white leading-none">Lv. 3</span>
          </div>
        </div>
      </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 gap-4 px-4 py-4">
      <div
        class="bg-card-light dark:bg-card-dark p-5 rounded-xl flex flex-col items-center justify-center text-center shadow-sm border border-primary/5">
        <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center mb-2">
          <span class="material-symbols-outlined text-primary text-[24px]">scale</span>
        </div>
        <span class="text-[#887a63] dark:text-stone-400 text-xs font-medium">現在の体重</span>
        <div class="flex items-baseline gap-1">
          <span class="text-xl font-bold text-[#181511] dark:text-white">
            {{ $weightText ?? '—' }}
          </span>
          <span class="text-xs font-bold text-[#887a63]">g</span>
        </div>
      </div>

      <div
        class="bg-card-light dark:bg-card-dark p-5 rounded-xl flex flex-col items-center justify-center text-center shadow-sm border border-primary/5">
        <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center mb-2">
          <span class="material-symbols-outlined text-primary text-[24px]">calendar_today</span>
        </div>
        <span class="text-[#887a63] dark:text-stone-400 text-xs font-medium">お迎えから</span>
        <div class="flex items-baseline gap-1">
          <span class="text-xl font-bold text-[#181511] dark:text-white">
            {{ $daysSinceArrival !== null ? $daysSinceArrival : '—' }}
          </span>
          <span class="text-xs font-bold text-[#887a63]">日</span>
        </div>
      </div>
    </div>
    {{-- Basic Info (誕生日/お迎え日/最後の給餌/最後の水換え) --}}
    @php
      $birthDate = $creature->birth_date
          ? \Illuminate\Support\Carbon::parse($creature->birth_date)->format('Y/m/d')
          : null;
      $arrivalDate = $creature->arrival_date
          ? \Illuminate\Support\Carbon::parse($creature->arrival_date)->format('Y/m/d')
          : null;

      // まだカラム/関連が無い想定でも落ちないように
      $lastFedAt = data_get($creature, 'last_fed_at');
      $lastWaterAt = data_get($creature, 'last_water_changed_at');

      $lastFedText = $lastFedAt ? \Illuminate\Support\Carbon::parse($lastFedAt)->format('Y/m/d H:i') : null;
      $lastWaterText = $lastWaterAt ? \Illuminate\Support\Carbon::parse($lastWaterAt)->format('Y/m/d H:i') : null;
    @endphp

    <div class="px-4 py-2">
      <div class="bg-card-light dark:bg-card-dark p-5 rounded-xl shadow-sm border border-primary/5">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-[#181511] dark:text-white text-md font-bold leading-tight tracking-tight">基本情報</h3>
          <span class="material-symbols-outlined text-primary/50">badge</span>
        </div>

        <div class="grid grid-cols-2 gap-3">
          {{-- 誕生日 --}}
          <div class="rounded-xl border border-primary/10 bg-white/60 dark:bg-white/5 p-4">
            <div class="flex items-center gap-2 mb-2">
              <span class="material-symbols-outlined text-primary text-[20px]">cake</span>
              <span class="text-xs font-bold text-[#887a63] dark:text-stone-400">誕生日(推定)</span>
            </div>
            <div class="text-sm font-bold text-[#181511] dark:text-white">
              {{ $birthDate ?? '—' }}
            </div>
          </div>

          {{-- お迎え日 --}}
          <div class="rounded-xl border border-primary/10 bg-white/60 dark:bg-white/5 p-4">
            <div class="flex items-center gap-2 mb-2">
              <span class="material-symbols-outlined text-primary text-[20px]">home_pin</span>
              <span class="text-xs font-bold text-[#887a63] dark:text-stone-400">お迎え日</span>
            </div>
            <div class="text-sm font-bold text-[#181511] dark:text-white">
              {{ $arrivalDate ?? '—' }}
            </div>
          </div>

          {{-- 最後の給餌 --}}
          <div class="rounded-xl border border-primary/10 bg-white/60 dark:bg-white/5 p-4">
            <div class="flex items-center gap-2 mb-2">
              <span class="material-symbols-outlined text-primary text-[20px]">restaurant</span>
              <span class="text-xs font-bold text-[#887a63] dark:text-stone-400">最後の給餌</span>
            </div>
            <div class="text-sm font-bold text-[#181511] dark:text-white">
              {{ $lastFedText ?? '—' }}
            </div>
          </div>

          {{-- 最後の水換え --}}
          <div class="rounded-xl border border-primary/10 bg-white/60 dark:bg-white/5 p-4">
            <div class="flex items-center gap-2 mb-2">
              <span class="material-symbols-outlined text-primary text-[20px]">water_drop</span>
              <span class="text-xs font-bold text-[#887a63] dark:text-stone-400">最後の水換え</span>
            </div>
            <div class="text-sm font-bold text-[#181511] dark:text-white">
              {{ $lastWaterText ?? '—' }}
            </div>
          </div>
        </div>

        <p class="mt-4 text-[11px] text-[#887a63] dark:text-stone-400 leading-relaxed">
          ※「最後の給餌 / 水換え」は、ログ機能を実装すると自動で更新されます。
        </p>
      </div>
    </div>

    {{-- Status Placeholders (未確定なので枠だけ) --}}
    <div class="px-4 py-2">
      <div class="bg-card-light dark:bg-card-dark p-5 rounded-xl shadow-sm border border-primary/5">
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-[#181511] dark:text-white text-md font-bold leading-tight tracking-tight">ステータス</h3>
          <span class="text-xs font-bold text-primary/70">準備中</span>
        </div>

        <div class="grid grid-cols-2 gap-3">
          @foreach ([['label' => '栄養バランス', 'icon' => 'science'], ['label' => '活力', 'icon' => 'bolt'], ['label' => '免疫', 'icon' => 'shield'], ['label' => '成長度', 'icon' => 'trending_up']] as $s)
            <div class="rounded-xl border border-primary/10 bg-white/40 dark:bg-white/5 p-4 opacity-80">
              <div class="flex items-center gap-2 mb-3">
                <span class="material-symbols-outlined text-primary text-[20px]">{{ $s['icon'] }}</span>
                <span class="text-xs font-bold text-[#887a63] dark:text-stone-400">{{ $s['label'] }}</span>
                <span class="material-symbols-outlined text-primary/40 text-[18px] ml-auto">lock</span>
              </div>

              {{-- 薄い進捗バー（仮） --}}
              <div class="h-2 w-full rounded-full bg-primary/10 dark:bg-primary/10 overflow-hidden">
                <div class="h-full w-[35%] bg-primary/30 rounded-full"></div>
              </div>

              <div class="mt-2 text-[11px] text-[#887a63] dark:text-stone-400">
                これから解放されます
              </div>
            </div>
          @endforeach
        </div>

        <p class="mt-4 text-[11px] text-[#887a63] dark:text-stone-400 leading-relaxed">
          ステータスの計算ルールが決まり次第、ここに数値・バー・アイコン演出を追加します。
        </p>
      </div>
    </div>

    {{-- Info banner（今は仮文言。後で最新ログから出す） --}}
    <div class="px-4 py-2">
      <div class="bg-primary/5 dark:bg-primary/10 rounded-xl p-4 flex items-center gap-4">
        <span class="material-symbols-outlined text-primary">info</span>
        <p class="text-xs leading-relaxed text-[#887a63] dark:text-stone-300">
          ステータスはこれから成長します。<br />
          まずは「今日のお世話」や「記録」をつけていきましょう。
        </p>
      </div>
    </div>

    {{-- Action buttons --}}
    <div
      class="fixed bottom-0 left-0 right-0 p-6 bg-gradient-to-t from-background-light dark:from-background-dark via-background-light/90 dark:via-background-dark/90 to-transparent">
      <div class="flex flex-col gap-3 max-w-[480px] mx-auto">
        <a href="{{ route('logs') }}"
          class="w-full bg-primary hover:bg-primary/90 text-white h-14 rounded-full flex items-center justify-center gap-3 shadow-lg shadow-primary/20 transition-all active:scale-95">
          <span class="material-symbols-outlined">restaurant</span>
          <span class="font-bold text-lg">今日のお世話</span>
        </a>

        <a href="{{ route('logs') }}"
          class="w-full bg-white dark:bg-stone-800 border border-primary/20 text-primary h-14 rounded-full flex items-center justify-center gap-3 transition-all active:scale-95">
          <span class="material-symbols-outlined">history</span>
          <span class="font-bold text-lg">記録を見る</span>
        </a>
      </div>
    </div>

    <div class="h-32"></div>
  </div>
@endsection
