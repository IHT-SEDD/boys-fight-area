<x-nav-link :href="route('home')" :active="request()->routeIs('home')">
 {{ __('home') }}
</x-nav-link>
<x-nav-link :href="route('event')" :active="request()->routeIs('event')">
 {{ __('events') }}
</x-nav-link>
<x-nav-link :href="route('ranking')" :active="request()->routeIs('ranking')">
 {{ __('rankings') }}
</x-nav-link>
<x-nav-link :href="route('merchandise')" :active="request()->routeIs('merchandise')">
 {{ __('merchandise') }}
</x-nav-link>

@role('superadmin')
<div class="sm:flex sm:items-center sm:ms-6">
 <x-dropdown align="right" width="48">
  <x-slot name="trigger">
   <button class="trigger-dropdown">
    <div>Master</div>

    <div class="ms-1">
     <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
      <path fill-rule="evenodd"
       d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
       clip-rule="evenodd" />
     </svg>
    </div>
   </button>
  </x-slot>

  <x-slot name="content">
   <x-dropdown-link :href="route('profile.edit')">
    {{ __('Fight Types') }}
   </x-dropdown-link>
   <x-dropdown-link :href="route('profile.edit')">
    {{ __('Weight Classes') }}
   </x-dropdown-link>
   <x-dropdown-link :href="route('profile.edit')">
    {{ __('Nationalities') }}
   </x-dropdown-link>
   <x-dropdown-link :href="route('profile.edit')">
    {{ __('Provinces') }}
   </x-dropdown-link>
   <x-dropdown-link :href="route('profile.edit')">
    {{ __('Cities') }}
   </x-dropdown-link>
   <x-dropdown-link :href="route('profile.edit')">
    {{ __('Stances') }}
   </x-dropdown-link>
   <x-dropdown-link :href="route('profile.edit')">
    {{ __('Fighters') }}
   </x-dropdown-link>
   <x-dropdown-link :href="route('profile.edit')">
    {{ __('Fighter Records') }}
   </x-dropdown-link>
  </x-slot>
 </x-dropdown>
</div>
@endrole