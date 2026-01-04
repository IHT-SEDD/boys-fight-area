@php
$images = [
'assets/images/past-fight-bf-demo1.jpg',
'assets/images/past-fight-bf-demo2.jpg',
'assets/images/past-fight-bf-demo3.jpg',
];
@endphp

<div x-data="{ showAll: false }" class="flex flex-col items-center justify-center">
  <h1 class="py-8 text-3xl font-bold text-white uppercase">PAST FIGHTS</h1>

  <div class="grid grid-cols-1 gap-8 px-6 pb-8 xl:grid-cols-3">
    @foreach ($images as $index => $image)
    <div x-show="showAll || {{ $index + 1 }} <= 4" x-transition class="relative w-full rounded-md group">
      <a href="#"
        class="absolute inset-0 z-10 m-auto h-fit w-fit button-default px-4 py-2 text-black bg-white hover:bg-yellow-rose hover:outline-yellow-rose hover:outline-offset-2 hover:outline opacity-0 pointer-events-none group-hover:opacity-100 group-hover:pointer-events-auto">
        Watch!
        <x-heroicon-s-chevron-right class="w-5 h-5" />
      </a>

      <img src="{{ asset($image) }}"
        class="w-full object-contain xl:object-cover rounded-md transition duration-300 group-hover:blur-sm" />
    </div>
    @endforeach
  </div>

  @if (count($images) > 4)
  <button x-show="!showAll" @click="showAll = true"
    class="button-default px-4 py-2 text-black bg-white hover:bg-yellow-rose hover:outline-yellow-rose hover:outline-offset-2 hover:outline">
    View More
    <x-heroicon-s-chevron-double-down class="w-5 h-5" />
  </button>

  <button x-show="showAll" @click="showAll = false"
    class="button-default px-4 py-2 text-black bg-white hover:bg-yellow-rose hover:outline-yellow-rose hover:outline-offset-2 hover:outline">
    Hide Some
    <x-heroicon-s-chevron-double-up class="w-5 h-5" />
  </button>
  @endif
</div>