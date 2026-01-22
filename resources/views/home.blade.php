@extends('layouts.app')

@section('title', 'rep-breed')

@section('content')
  <x-top-app-bar title="rep-breed" tagline="育てる、記録する、成長を楽しむ" />

  <div class="flex flex-col gap-6 px-4 pb-24">
    {{-- 飼育中の個体（空状態） --}}
    <section>
      <div class="flex items-center justify-between mb-3">
        <h2 class="text-[#181511] dark:text-white text-xl font-bold leading-tight tracking-tight">飼育中の個体</h2>
        <span class="material-symbols-outlined text-primary/40">pets</span>
      </div>

      @if ($creatures->isEmpty())
        {{-- Empty State --}}
        <div
          class="bg-white dark:bg-[#2d251a] rounded-xl p-8 soft-shadow flex flex-col items-center gap-6 border border-soft-amber dark:border-primary/10">
          <div
            class="w-full max-w-[280px] aspect-square bg-soft-amber dark:bg-primary/5 rounded-full flex items-center justify-center relative overflow-hidden">
            <div
              class="absolute inset-0 opacity-20 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary via-transparent to-transparent">
            </div>
            <div class="bg-center bg-no-repeat bg-contain w-40 h-40"
              style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuBedDHT-BuoviyJvA_bQEnEDI9SCAnlbNl7Ij60BXqP6TJWvU_dFLRAJPfFSL1RBxkksRLGF2AMsOoZ3gkpyKBGuIA-h_-dzDLgL_BWj1CnOZVyEqhLHkqvqm4SLX0RYutT_JZfeDafr68WDPAV08oxlqtjzuPPReNqQ6eCHTrCNrsTPk_vpEu0Sh-qCAQWwGK9xuB8ztWLiXfEEcWqbokuLzDaRsit-aJlicCJkPh8hqOVv1bXVZkJ0hHV5zkMUMF85UYJqJOI0Ws");'>
            </div>
          </div>

          <div class="flex flex-col items-center gap-2">
            <p class="text-[#181511] dark:text-white text-lg font-bold leading-tight text-center">まだお友達がいません</p>
            <p class="text-[#6e5d44] dark:text-[#a89985] text-sm font-normal leading-relaxed text-center max-w-[240px]">
              最初の一歩を踏み出して、ペットとの旅を始めましょう！
            </p>
          </div>

          <a href="{{ route('creatures.index') }}"
            class="flex w-full items-center justify-center gap-2 rounded-xl h-12 px-6 bg-primary text-white text-base font-bold transition-transform active:scale-95 shadow-lg shadow-primary/20">
            <span class="material-symbols-outlined">add_circle</span>
            <span>新しい個体を登録する</span>
          </a>
        </div>
      @else
        {{-- List --}}
        <div class="grid gap-3">
          @foreach ($creatures as $creature)
            <a href="{{ route('creatures.show', $creature) }}"
              class="bg-white dark:bg-[#2d251a] rounded-xl p-4 soft-shadow border border-soft-amber dark:border-primary/10 flex items-center justify-between transition-transform active:scale-[0.99]">
              <div class="flex items-center gap-3">
                <div
                  class="size-12 rounded-full bg-soft-amber dark:bg-primary/10 flex items-center justify-center text-primary">
                  <span class="material-symbols-outlined">pets</span>
                </div>
                <div class="flex flex-col">
                  <div class="text-[#181511] dark:text-white font-bold leading-tight">
                    {{ $creature->name }}
                  </div>
                  <div class="text-xs text-[#887a63] dark:text-[#a89985]">
                    {{ $creature->scientific_name ?? '（学名未入力）' }}
                  </div>
                </div>
              </div>

              <span class="material-symbols-outlined text-primary/50">chevron_right</span>
            </a>
          @endforeach
        </div>

        <div class="mt-4">
          <a href="{{ route('creatures.index') }}"
            class="flex w-full items-center justify-center gap-2 rounded-xl h-12 px-6 bg-primary text-white text-base font-bold transition-transform active:scale-95 shadow-lg shadow-primary/20">
            <span class="material-symbols-outlined">add_circle</span>
            <span>新しい個体を登録する</span>
          </a>
        </div>
      @endif
    </section>


    {{-- 今日のお世話 --}}
    <section>
      <div class="flex items-center justify-between mb-3">
        <h2 class="text-[#181511] dark:text-white text-xl font-bold leading-tight tracking-tight">今日のお世話</h2>
      </div>

      <div class="grid grid-cols-3 gap-3">
        @foreach ([['icon' => 'restaurant', 'label' => 'ごはん'], ['icon' => 'water_drop', 'label' => '霧吹き'], ['icon' => 'cleaning_services', 'label' => 'そうじ']] as $item)
          <div
            class="bg-white dark:bg-[#2d251a] p-4 rounded-xl soft-shadow border border-soft-amber dark:border-primary/10 flex flex-col items-center gap-2 opacity-60">
            <div
              class="size-10 rounded-full bg-soft-amber dark:bg-primary/20 flex items-center justify-center text-primary">
              <span class="material-symbols-outlined">{{ $item['icon'] }}</span>
            </div>
            <span class="text-xs font-bold">{{ $item['label'] }}</span>
          </div>
        @endforeach
      </div>

      <p class="text-center text-xs text-[#887a63] mt-4 italic">個体を登録するとスケジュールが表示されます</p>
    </section>

    {{-- 成長の記録 --}}
    <section>
      <div class="flex items-center justify-between mb-3">
        <h2 class="text-[#181511] dark:text-white text-xl font-bold leading-tight tracking-tight">成長の記録</h2>
      </div>

      <div
        class="bg-white dark:bg-[#2d251a] p-6 rounded-xl soft-shadow border border-dashed border-primary/30 flex flex-col items-center justify-center min-h-[120px]">
        <span class="material-symbols-outlined text-primary/20 text-4xl mb-2">monitoring</span>
        <p class="text-[#887a63] text-sm">記録データがまだありません</p>
      </div>
    </section>
  </div>

  {{-- ✅ FAB：個体登録へ --}}
  <x-fab :href="route('creatures.create')" icon="add" label="個体を登録" />

  {{-- ✅ BottomNav：ホームをactive --}}
  <x-bottom-nav active="home" />
@endsection
