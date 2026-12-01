@props(['alt' => 'Animasi permainan badminton'])

<img
    src="{{ asset('images/badminton-rally.gif') }}"
    alt="{{ $alt }}"
    loading="lazy"
    decoding="async"
    {{ $attributes->merge(['class' => 'rounded-2xl border border-slate-200 object-cover dark:border-slate-700']) }}
>
