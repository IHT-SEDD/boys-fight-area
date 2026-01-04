<div
  style="background-image: url('{{ asset('assets/images/bfa-lightning.PNG') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;"
  class="flex flex-col items-center justify-center">
  <h1 class="font-bold text-4xl text-white uppercase pt-8 tracking-wider">PAST EVENTS</h1>

  <div class="flex flex-col lg:flex-row items-center justify-center gap-5 max-w-6xl py-8 px-6">
    <div class="relative group w-full rounded-md">
      <a href="#"
        class="absolute inset-0 z-10 m-auto h-fit w-fit button-default px-4 py-2 text-black bg-white hover:bg-yellow-rose hover:outline-yellow-rose hover:outline-offset-2 hover:outline opacity-0 pointer-events-none group-hover:opacity-100 group-hover:pointer-events-auto">
        Watch Replay!
        <x-heroicon-s-chevron-right class="w-5 h-5" />
      </a>

      <img src="{{ asset('assets/images/past-event-bf-demo1.jpg') }}"
        class="w-full max-w-xs object-contain xl:object-cover rounded-md transition duration-300 group-hover:blur-xs" />
    </div>
  </div>
</div>