@props([
  'title' => 'rep-breed',
  'tagline' => null,
  'notificationHref' => null,
])

<div class="flex items-center px-4 pt-6 pb-2 justify-between">
  <div class="text-primary flex size-12 shrink-0 items-center justify-center">
    <span class="material-symbols-outlined text-3xl">wb_sunny</span>
  </div>

  <h1 class="text-primary text-2xl font-bold leading-tight tracking-tight flex-1 text-center">
    {{ $title }}
  </h1>

  <div class="flex w-12 items-center justify-end">
    @if($notificationHref)
      <a href="{{ $notificationHref }}"
         class="flex size-10 items-center justify-center rounded-full bg-soft-amber dark:bg-primary/20 text-primary transition-transform active:scale-95">
        <span class="material-symbols-outlined">notifications</span>
      </a>
    @else
      <button type="button"
        class="flex size-10 cursor-pointer items-center justify-center rounded-full bg-soft-amber dark:bg-primary/20 text-primary transition-transform active:scale-95"
        aria-label="通知（未実装）">
        <span class="material-symbols-outlined">notifications</span>
      </button>
    @endif
  </div>
</div>

@if($tagline)
  <p class="text-primary/70 text-sm font-medium leading-normal pb-6 pt-1 px-4 text-center">
    {{ $tagline }}
  </p>
@endif
