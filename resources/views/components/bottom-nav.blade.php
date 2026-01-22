@props([
  'active' => 'home', // home|creatures|logs|settings
])

@php
  $itemBase = 'flex flex-col items-center gap-1';
  $activeCls = 'text-primary';
  $inactiveCls = 'text-[#887a63] dark:text-[#a89985]';
@endphp

<nav class="fixed bottom-0 w-full bg-white/80 dark:bg-background-dark/80 backdrop-blur-lg border-t border-soft-amber dark:border-primary/10 px-6 py-3 pb-8 flex justify-between items-center">
  <a class="{{ $itemBase }} {{ $active === 'home' ? $activeCls : $inactiveCls }}" href="{{ route('home') }}">
    <span class="material-symbols-outlined {{ $active === 'home' ? 'fill-[1]' : '' }}">home</span>
    <span class="text-[10px] {{ $active === 'home' ? 'font-bold' : 'font-medium' }}">ホーム</span>
  </a>

  <a class="{{ $itemBase }} {{ $active === 'creatures' ? $activeCls : $inactiveCls }}" href="{{ route('creatures.index') }}">
    <span class="material-symbols-outlined {{ $active === 'creatures' ? 'fill-[1]' : '' }}">pets</span>
    <span class="text-[10px] {{ $active === 'creatures' ? 'font-bold' : 'font-medium' }}">個体</span>
  </a>

  <a class="{{ $itemBase }} {{ $active === 'logs' ? $activeCls : $inactiveCls }}" href="{{ route('logs') }}">
    <span class="material-symbols-outlined {{ $active === 'logs' ? 'fill-[1]' : '' }}">history_edu</span>
    <span class="text-[10px] {{ $active === 'logs' ? 'font-bold' : 'font-medium' }}">ログ</span>
  </a>

  <a class="{{ $itemBase }} {{ $active === 'settings' ? $activeCls : $inactiveCls }}" href="{{ route('settings') }}">
    <span class="material-symbols-outlined {{ $active === 'settings' ? 'fill-[1]' : '' }}">settings</span>
    <span class="text-[10px] {{ $active === 'settings' ? 'font-bold' : 'font-medium' }}">設定</span>
  </a>
</nav>
