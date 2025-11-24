@props(['id' => 'mySwapper'])

<div class="swiper" id="{{ $id }}">
    <div class="swiper-wrapper">
        {{ $slot }}
    </div>

    <div class="swiper-pagination"></div>
    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>
</div>