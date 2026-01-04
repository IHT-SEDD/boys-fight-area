<div class="w-full p-5 flex flex-col lg:flex-row items-stretch justify-between gap-6">
  {{-- Left Content --}}
  <div class="w-full flex flex-col items-start justify-center space-y-6">
    <h1 class="text-3xl font-bold text-snow uppercase">ABOUT</h1>

    <p class="text-lg lg:text-xl font-semibold text-snow uppercase">
      Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolorem voluptatibus ex ad repellat molestias hic
      reprehenderit nulla, magni, ratione quam sit quia, facilis quod repellendus nisi. Sequi odio repudiandae fugiat.
    </p>

    <p class="text-xl font-semibold text-snow uppercase">
      Lorem ipsum dolor, sit amet consectetur adipisicing elit. Necessitatibus vel ipsam distinctio, esse animi tempore
      enim omnis eveniet ea eius. Et doloremque saepe inventore nemo laboriosam maxime esse laudantium quaerat?
    </p>

    <a href="#"
      class="button-default px-4 py-2 text-black bg-white hover:bg-yellow-rose hover:outline-yellow-rose hover:outline-offset-2 hover:outline">
      FOR MORE INFORMATION
      <x-heroicon-s-chevron-right class="w-5 h-5" />
    </a>
  </div>

  {{-- Right Image --}}
  <div class="w-full flex items-center justify-center">
    <video src="{{ asset('assets/videos/bfa-video1.mp4') }}" class="w-full object-contain 3xl:object-cover" autoplay
      loop muted playsinline></video>
  </div>
</div>