{{-- Photo slot: the image if public/assets/img/{file} exists, otherwise a neutral gray block. --}}
@php
    $mediaPath = public_path('assets/img/'.$file);
    $mediaExists = is_file($mediaPath);
    $mediaSize = $mediaExists ? @getimagesize($mediaPath) : false;
@endphp
@if ($mediaExists)
    <img class="media-img {{ $class ?? '' }}"
         src="{{ asset('assets/img/'.$file) }}?v={{ filemtime($mediaPath) }}"
         alt="{{ $alt ?? '' }}"
         width="{{ $mediaSize[0] ?? 1600 }}"
         height="{{ $mediaSize[1] ?? 1200 }}"
         decoding="async"
         @if ($eager ?? false) fetchpriority="high" @else loading="lazy" @endif>
@else
    <div class="media-empty {{ $class ?? '' }}" aria-hidden="true"></div>
@endif
