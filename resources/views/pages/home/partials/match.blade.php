<div class="flex flex-col items-center w-full gap-7">
 <!-- FIGHT CARD -->
 @foreach (range(1, 6) as $i)
 <div class="flex flex-col items-center w-full">
  <div class="flex flex-col lg:flex-row items-stretch justify-between w-full bg-zinc-50 shadow-inner">
   <!-- LEFT FIGHTER -->
   <div class="flex items-center w-full border-t-7 border-venetian-red">
    <div class="flex justify-between w-full lg:px-12 px-8">
     <img src="{{ asset('assets/images/fight-card-demo1.png') }}"
      class="w-auto lg:max-h-52 max-h-44 pt-2 object-contain" />

     <div class="flex flex-col items-center justify-center lg:items-end lg:justify-end lg:py-12 py-10">
      <div class="flex items-center justify-start gap-2 px-12 block lg:hidden">
       <img src="{{ asset('assets/images/indonesia-flag.png') }}" class="w-auto max-h-5 object-contain" />
       <span class="text-xl font-mono font-semibold text-davy-gray uppercase">NAGASAKTI</span>
      </div>

      <span class="hidden lg:block lg:text-xl text-lg font-mono font-semibold text-davy-gray uppercase">NAGASAKTI</span>
      <span class="lg:text-4xl text-3xl font-bold text-black uppercase">RONAL SIAHAAN</span>
     </div>
    </div>
   </div>

   <!-- VS COLUMN -->
   <div
    class="flex flex-row lg:flex-col justify-between items-center w-full lg:w-fit min-h-full py-12 px-10 lg:px-4 bg-zinc-100 lg:bg-transparent">
    <h1 class="text-2xl font-bold text-davy-gray uppercase lg:hidden block">LIGHTWEIGHT</h1>
    <h1 class="text-3xl font-bold text-black uppercase">VS</h1>
    <h1 class="text-2xl font-bold text-davy-gray uppercase lg:hidden block">KICKSTRIKING</h1>
   </div>

   <!-- RIGHT FIGHTER -->
   <div class="flex items-center w-full border-b-7 lg:border-t-7 lg:border-b-0 border-blinking-blue">
    <div class="flex justify-between w-full lg:px-12 px-8">

     <div class="flex flex-col items-center justify-center lg:items-end lg:justify-end lg:py-12 py-10">
      <div class="flex items-center justify-start gap-2 px-12 block lg:hidden">
       <img src="{{ asset('assets/images/malaysia-flag.png') }}" class="w-auto max-h-5 object-contain" />
       <span class="text-xl font-mono font-semibold text-davy-gray uppercase">PRINCE</span>
      </div>

      <span class="hidden lg:block lg:text-xl text-lg font-mono font-semibold text-davy-gray uppercase">PRINCE</span>
      <span class="lg:text-4xl text-3xl font-bold text-black uppercase">PUTRA ABDULLAH</span>
     </div>

     <img src="{{ asset('assets/images/fight-card-demo2.png') }}"
      class="w-auto lg:max-h-52 max-h-44 pt-2 object-contain" />
    </div>
   </div>
  </div>

  <!-- FLAG ROW - DESKTOP ONLY -->
  <div class="hidden lg:flex items-center justify-between w-full py-3 bg-zinc-100">
   <!-- LEFT -->
   <div class="w-full">
    <div class="flex items-center justify-start gap-2 px-12">
     <img src="{{ asset('assets/images/indonesia-flag.png') }}" class="w-auto max-h-6 object-contain" />
     <p class="text-lg font-semibold text-black uppercase">INDONESIA</p>
    </div>
   </div>

   <!-- CENTER -->
   <div class="flex items-center justify-center w-fit px-4">
    <h1 class="text-xl font-bold text-black uppercase">KICKSTRIKING</h1>
   </div>

   <!-- RIGHT -->
   <div class="w-full">
    <div class="flex items-center justify-end gap-2 px-12">
     <p class="text-lg font-semibold text-black uppercase">MALAYSIA</p>
     <img src="{{ asset('assets/images/malaysia-flag.png') }}" class="w-auto max-h-6 object-contain" />
    </div>
   </div>
  </div>
 </div>
 @endforeach
</div>