<x-app-layout>
 <div class="w-full mx-auto flex items-center justify-center gap-6 py-6">
  <button class="text-3xl font-bold text-yellow-rose tracking-wider">UPCOMING</button>
  <button class="text-3xl font-bold text-white tracking-wider">PAST</button>
 </div>

 <p class="text-center text-base font-semibold text-white py-4">3 events</p>

 <div class="w-full max-w-8xl mx-auto">
  @include('pages.event.partials.event-list')
 </div>

 @push('styles')
 @endpush

 @push('scripts')
 @endpush
</x-app-layout>