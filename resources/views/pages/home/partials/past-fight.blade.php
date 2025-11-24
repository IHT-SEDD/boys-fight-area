<div x-data="{ showAll: false }" class="flex flex-col items-center justify-center">
  <h1 class="py-8 text-3xl font-bold text-white uppercase">PAST FIGHTS</h1>

  <div class="grid grid-cols-1 gap-8 px-6 pb-8 xl:grid-cols-2">
    @foreach (range(1, 10) as $i)
    <div x-show="showAll || {{ $i }} <= 4" x-transition class="relative w-full rounded-md group">
      <a href="#"
        class="absolute inset-0 z-10 m-auto h-fit w-fit flex items-center justify-center gap-3 px-4 py-2 text-xl font-semibold text-black uppercase transition-all duration-200 bg-white opacity-0 pointer-events-none group-hover:opacity-100 group-hover:pointer-events-auto hover:text-white hover:bg-venetian-red hover:outline hover:outline-offset-2 hover:outline-venetian-red">
        Watch!
        <x-heroicon-s-chevron-right class="w-5 h-5" />
      </a>

      <img src="{{ asset('assets/images/past-fight-bf-demo.jpg') }}"
        class="w-full object-contain xl:object-cover rounded-md transition duration-300 group-hover:blur-sm" />
    </div>
    @endforeach
  </div>

  <button x-show="!showAll" @click="showAll = true"
    class="px-4 py-2 font-semibold uppercase text-xl text-black bg-white hover:text-white hover:bg-venetian-red hover:outline-venetian-red hover:outline-offset-2 hover:outline transition-colors duration-200 flex items-center justify-center gap-3">
    View More
    <x-heroicon-s-chevron-double-down class="w-5 h-5" />
  </button>

  <button x-show="showAll" @click="showAll = false"
    class="px-4 py-2 font-semibold uppercase text-xl text-black bg-white mt-4 hover:text-white hover:bg-venetian-red hover:outline-venetian-red hover:outline-offset-2 hover:outline transition-colors duration-200 flex items-center justify-center gap-3">
    Hide Some
    <x-heroicon-s-chevron-double-up class="w-5 h-5" />
  </button>
</div>