<x-app-layout>
 {{-- Hero image --}}
 <div class="hidden sm:block 3xl:min-h-screen">
  <img src="{{ asset('assets/images/bfa-backdrop.jpg') }}" class="w-full object-contain 3xl:object-cover" />
 </div>

 {{-- Swiper --}}
 <div class="sm:hidden w-full">
  <x-swiper id="swiper-hero">
   <div class="swiper-slide">
    <img src="{{ asset('assets/images/demo-swiper1.png') }}" class="w-full object-contain" />
   </div>
   <div class="swiper-slide">
    <img src="{{ asset('assets/images/demo-swiper2.png') }}" class="w-full object-contain" />
   </div>
  </x-swiper>
 </div>

 {{-- Buy ticket button --}}
 <div class="w-full flex items-center justify-center py-8">
  <a href="#"
   class="button-default px-4 py-2 text-black bg-white hover:bg-yellow-rose hover:outline-yellow-rose hover:outline-offset-2 hover:outline">
   Buy ticket!
   <x-heroicon-s-chevron-right class="w-5 h-5" />
  </a>
 </div>

 {{-- Fight Card Match --}}
 <div class="w-full max-w-9xl mx-auto pb-8">
  @include('pages.home.partials.match')
 </div>

 {{-- About --}}
 <div class="w-full max-w-11xl mx-auto pb-8">
  @include('pages.home.partials.about')
 </div>

 {{-- Past Fights --}}
 <div class="w-full max-w-11xl mx-auto pb-8">
  @include('pages.home.partials.past-fight')
 </div>

 {{-- Past Events --}}
 <div class="w-full mx-auto">
  @include('pages.home.partials.past-event')
 </div>

 {{-- Achievements --}}
 <div class="w-full mx-auto">
  @include('pages.home.partials.achievement')
 </div>

 @push('styles')
 <link rel="stylesheet" href="{{ asset('assets/css/vendors/swiper-bundle.min.css') }}">
 @endpush

 @push('scripts')
 <script src="{{ asset('assets/js/vendors/swiper-bundle.min.js') }}"></script>
 <script src="{{ asset('assets/js/home/index.js') }}"></script>
 @endpush
</x-app-layout>