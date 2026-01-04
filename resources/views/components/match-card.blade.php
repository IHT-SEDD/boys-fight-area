@props([
'imgSrcFighterBlueCorner' => 'assets/images/placeholder-fighter1.png',
'imgSrcFighterRedCorner' => 'assets/images/placeholder-fighter2.png',
'imgFlagSrcFighterBlueCorner' => 'assets/images/malaysia-flag.png',
'imgFlagSrcFighterRedCorner' => 'assets/images/indonesia-flag.png',
])

<div class="flex flex-col items-center w-full">
    {{-- Main --}}
    <div class="flex flex-row items-stretch justify-between w-full">
        <!-- RED CORNER -->
        <div class="flex items-center w-fit">
            <img src="{{ asset($imgSrcFighterRedCorner) }}" class="w-auto lg:max-h-52 max-h-36 pt-2 object-contain" />
        </div>

        <!-- BIODATA -->
        <div class="flex flex-col items-center justify-between w-full">
            <div class="flex flex-row gap-2 lg:gap-0 lg:flex-col items-center justify-center w-full lg:pb-0 pb-2">
                <p class="fight-division">FIGHT DIVISION</p>
                <p class="weight-division">WEIGHT DIVISION</p>
            </div>
            <div class="flex flex-col items-center justify-center w-full">
                <div class="flex flex-row justify-between items-center w-full">
                    <div class="flex flex-col items-center lg:items-end justify-center text-center w-full lg:p-6 p-0">
                        <p class="fighter-nickname-red">NICKNAME FIGHTER</p>
                        <p class="fighter-name">FULLNAME FIGHTER</p>
                    </div>
                    <p class="vs-text">VS</p>
                    <div class="flex flex-col items-center lg:items-start justify-center text-center w-full lg:p-6 p-0">
                        <p class="fighter-nickname-blue">NICKNAME FIGHTER</p>
                        <p class="fighter-name">FULLNAME FIGHTER</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- BLUE CORNER -->
        <div class="flex items-center w-fit">
            <img src="{{ asset($imgSrcFighterBlueCorner) }}" class="w-auto lg:max-h-52 max-h-36 pt-2 object-contain" />
        </div>
    </div>

    {{-- Footer --}}
    <div class="flex items-center justify-between w-full py-1 lg:py-3 bg-snow">
        <!-- RED CORNER -->
        <div class="w-fit lg:w-full flex justify-center items-start">
            <div class="flex items-center justify-center lg:justify-end lg:gap-2 gap-3 px-4">
                <img src="{{ asset($imgFlagSrcFighterRedCorner) }}" class="w-auto max-h-4 lg:max-h-6 object-contain" />
                <p class="fighter-country">FLAG NAME</p>
            </div>
        </div>

        <!-- CENTER -->
        <div class="flex items-center justify-center w-fit lg:w-full px-2">
            <p class="title-bout-text">TITLE BOUT</p>
        </div>

        <!-- BLUE CORNER -->
        <div class="w-fit lg:w-full flex justify-center items-end">
            <div class="flex items-center justify-start lg:justify-start lg:gap-2 gap-3 px-4">
                <p class="fighter-country">FLAG NAME</p>
                <img src="{{ asset($imgFlagSrcFighterBlueCorner) }}" class="w-auto max-h-4 lg:max-h-6 object-contain" />
            </div>
        </div>
    </div>
</div>