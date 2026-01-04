@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge([
'class' => '
appearance-none
bg-transparent
border-1.5
border-snow/50
text-snow
outline-none
focus:outline-none
focus:border-yellow-rose
focus:ring-0
py-2.5
px-3
transition-colors
duration-200
rounded-lg
placeholder:text-sm
placeholder:text-snow/80
'
]) }}
>