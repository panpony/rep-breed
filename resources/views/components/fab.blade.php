@props([
  'href' => null,
  'icon' => 'add',
  'label' => '追加',
])

<div class="fixed bottom-24 right-6">
  @if($href)
    <a href="{{ $href }}"
       class="size-14 rounded-full bg-primary text-white flex items-center justify-center shadow-xl shadow-primary/40 active:scale-90 transition-transform"
       aria-label="{{ $label }}">
      <span class="material-symbols-outlined text-3xl">{{ $icon }}</span>
    </a>
  @else
    <button type="button"
      class="size-14 rounded-full bg-primary text-white flex items-center justify-center shadow-xl shadow-primary/40 active:scale-90 transition-transform"
      aria-label="{{ $label }}">
      <span class="material-symbols-outlined text-3xl">{{ $icon }}</span>
    </button>
  @endif
</div>
