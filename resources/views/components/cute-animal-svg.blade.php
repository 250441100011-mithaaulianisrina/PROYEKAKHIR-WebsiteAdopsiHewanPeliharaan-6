@props([
    'name' => 'paw-heart',
    'size' => '36',
    'class' => '',
])

@php
    $s = (int) $size;
@endphp

@switch($name)
    @case('cat')
        {{-- Cute Smiling Ginger-Cream Kitty --}}
        <svg width="{{ $s }}" height="{{ $s }}" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="32" cy="32" r="30" fill="#FDF3E3" stroke="#E8B980" stroke-width="2"/>
            <path d="M16 25L14 11L26 19C28 18.4 30 18 32 18C34 18 36 18.4 38 19L50 11L48 25C50.5 28.2 52 32 52 36C52 46 43 52 32 52C21 52 12 46 12 36C12 32 13.5 28.2 16 25Z" fill="#F4C78E"/>
            <path d="M17.5 22L16.5 14L23.5 19" fill="#F7A8A8"/>
            <path d="M46.5 22L47.5 14L40.5 19" fill="#F7A8A8"/>
            <ellipse cx="23.5" cy="34" rx="2.6" ry="3" fill="#233D32"/>
            <ellipse cx="40.5" cy="34" rx="2.6" ry="3" fill="#233D32"/>
            <circle cx="22.7" cy="33" r="0.9" fill="#FFFFFF"/>
            <circle cx="39.7" cy="33" r="0.9" fill="#FFFFFF"/>
            <ellipse cx="18.5" cy="38.5" rx="3.5" ry="2" fill="#F4A09C" opacity="0.65"/>
            <ellipse cx="45.5" cy="38.5" rx="3.5" ry="2" fill="#F4A09C" opacity="0.65"/>
            <path d="M30 37.5H34L32 40L30 37.5Z" fill="#D97A76"/>
            <path d="M27.5 41.5C28.8 43 30.8 43 32 41.2C33.2 43 35.2 43 36.5 41.5" stroke="#5A3D2B" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M12 36H19M13 40H19M52 36H45M51 40H45" stroke="#8B5E3C" stroke-width="1.4" stroke-linecap="round" opacity="0.6"/>
        </svg>
        @break

    @case('dog')
        {{-- Cute Happy Floppy-Ear Puppy --}}
        <svg width="{{ $s }}" height="{{ $s }}" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="32" cy="32" r="30" fill="#EDF3EC" stroke="#A3BEA2" stroke-width="2"/>
            <ellipse cx="14.5" cy="32" rx="6.5" ry="12" transform="rotate(14 14.5 32)" fill="#9E6E4B"/>
            <ellipse cx="49.5" cy="32" rx="6.5" ry="12" transform="rotate(-14 49.5 32)" fill="#9E6E4B"/>
            <path d="M16 32C16 21 23 15 32 15C41 15 48 21 48 32C48 43 41 50 32 50C23 50 16 43 16 32Z" fill="#E8C294"/>
            <ellipse cx="32" cy="39" rx="10" ry="8" fill="#FFF7EB"/>
            <circle cx="24.5" cy="30" r="2.6" fill="#233D32"/>
            <circle cx="39.5" cy="30" r="2.6" fill="#233D32"/>
            <circle cx="23.8" cy="29.1" r="0.9" fill="#FFFFFF"/>
            <circle cx="38.8" cy="29.1" r="0.9" fill="#FFFFFF"/>
            <ellipse cx="20" cy="34.5" rx="3" ry="1.8" fill="#F4A09C" opacity="0.6"/>
            <ellipse cx="44" cy="34.5" rx="3" ry="1.8" fill="#F4A09C" opacity="0.6"/>
            <ellipse cx="32" cy="35.5" rx="3.4" ry="2.4" fill="#3B281E"/>
            <path d="M28 40C29.5 42 31 42 32 40C33 42 34.5 42 36 40" stroke="#5A3D2B" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M30 41.5C30 44.5 34 44.5 34 41.5" fill="#F08B8B"/>
        </svg>
        @break

    @case('rabbit')
        {{-- Cute Fluffy Bunny --}}
        <svg width="{{ $s }}" height="{{ $s }}" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="32" cy="32" r="30" fill="#FBF0EC" stroke="#E8B9A2" stroke-width="2"/>
            <ellipse cx="23" cy="19" rx="4.5" ry="11" transform="rotate(-8 23 19)" fill="#FFFDF9" stroke="#E5D5C3" stroke-width="1.2"/>
            <ellipse cx="41" cy="19" rx="4.5" ry="11" transform="rotate(8 41 19)" fill="#FFFDF9" stroke="#E5D5C3" stroke-width="1.2"/>
            <ellipse cx="23" cy="20" rx="2.2" ry="7" transform="rotate(-8 23 20)" fill="#F7B8B8"/>
            <ellipse cx="41" cy="20" rx="2.2" ry="7" transform="rotate(8 41 20)" fill="#F7B8B8"/>
            <ellipse cx="32" cy="38" rx="16.5" ry="13.5" fill="#FFFDF9" stroke="#E5D5C3" stroke-width="1.2"/>
            <circle cx="25" cy="36" r="2.4" fill="#233D32"/>
            <circle cx="39" cy="36" r="2.4" fill="#233D32"/>
            <circle cx="24.3" cy="35.1" r="0.85" fill="#FFFFFF"/>
            <circle cx="38.3" cy="35.1" r="0.85" fill="#FFFFFF"/>
            <ellipse cx="20" cy="40" rx="3.2" ry="1.9" fill="#F7A8A8" opacity="0.65"/>
            <ellipse cx="44" cy="40" rx="3.2" ry="1.9" fill="#F7A8A8" opacity="0.65"/>
            <ellipse cx="32" cy="39.2" rx="2" ry="1.4" fill="#EB8C95"/>
            <path d="M29 42C30.2 43.2 31.3 43.2 32 41.8C32.7 43.2 33.8 43.2 35 42" stroke="#7A5A4A" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
        @break

    @case('fish')
        {{-- Cute Bubbly Tropical Fish --}}
        <svg width="{{ $s }}" height="{{ $s }}" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="32" cy="32" r="30" fill="#E6F4F7" stroke="#8BC3D0" stroke-width="2"/>
            <path d="M44 32L54 23V41L44 32Z" fill="#F3A65B"/>
            <ellipse cx="30" cy="33" rx="15" ry="11" fill="#F7B963"/>
            <path d="M24 22.5C27 17 34 17 36 22.5" fill="#F3954B"/>
            <path d="M27 23C25 29 25 37 27 43" stroke="#FFF8EC" stroke-width="3" stroke-linecap="round"/>
            <circle cx="20.5" cy="31" r="2.4" fill="#1D353F"/>
            <circle cx="19.8" cy="30.2" r="0.85" fill="#FFFFFF"/>
            <circle cx="13" cy="22" r="2.2" fill="#FFFFFF" stroke="#6BAEC0" stroke-width="1.2"/>
            <circle cx="17" cy="16" r="1.5" fill="#FFFFFF" stroke="#6BAEC0" stroke-width="1.2"/>
        </svg>
        @break

    @case('sleeping-cat')
        {{-- Cute Cozy Sleeping Kitty for Empty States --}}
        <svg width="{{ $s }}" height="{{ $s }}" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <ellipse cx="40" cy="64" rx="28" ry="6" fill="#E8DFCF"/>
            <ellipse cx="42" cy="48" rx="22" ry="15" fill="#F4C78E"/>
            <path d="M20 50C14 48 12 41 18 39" stroke="#E0A866" stroke-width="4.5" stroke-linecap="round"/>
            <circle cx="31" cy="40" r="13" fill="#F7D5A8"/>
            <path d="M21 31L20 20L29 27" fill="#F4C78E"/>
            <path d="M35 27L43 20L42 31" fill="#F4C78E"/>
            <path d="M24 39C25.5 41 27.5 41 29 39" stroke="#5A3D2B" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M33 39C34.5 41 36.5 41 38 39" stroke="#5A3D2B" stroke-width="1.8" stroke-linecap="round"/>
            <ellipse cx="31" cy="42.5" rx="1.6" ry="1.1" fill="#D97A76"/>
            <ellipse cx="22.5" cy="42" rx="2.5" ry="1.4" fill="#F4A09C" opacity="0.6"/>
            <ellipse cx="39.5" cy="42" rx="2.5" ry="1.4" fill="#F4A09C" opacity="0.6"/>
            <text x="53" y="26" fill="#8B5E3C" font-size="11" font-weight="700" font-family="sans-serif">z</text>
            <text x="60" y="19" fill="#B99A62" font-size="9" font-weight="700" font-family="sans-serif">z</text>
        </svg>
        @break

    @case('bird')
        {{-- Cute Cheerful Songbird --}}
        <svg width="{{ $s }}" height="{{ $s }}" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="32" cy="32" r="30" fill="#EFF7FA" stroke="#99C7DB" stroke-width="2"/>
            <path d="M44 37L54 31L51 41L44 37Z" fill="#5D9CEC"/>
            <ellipse cx="31" cy="35" rx="15" ry="13" fill="#74B9FF"/>
            <ellipse cx="30" cy="40" rx="10" ry="7.5" fill="#FFF7E2"/>
            <path d="M27 22C29 17 34 17 35 22" fill="#5D9CEC"/>
            <path d="M16 33L10 35L16 38Z" fill="#F6B93B"/>
            <circle cx="22.5" cy="31" r="2.5" fill="#1E2D26"/>
            <circle cx="21.8" cy="30.2" r="0.9" fill="#FFFFFF"/>
            <ellipse cx="24" cy="35.5" rx="2.8" ry="1.6" fill="#F8A5A5" opacity="0.7"/>
            <path d="M31 33C36 31 41 34 39 39C35 40 31 38 31 33Z" fill="#4A89DC"/>
            <path d="M27 47V52M35 47V52" stroke="#E58E26" stroke-width="2" stroke-linecap="round"/>
        </svg>
        @break

    @case('turtle')
        {{-- Cute Smiling Little Turtle --}}
        <svg width="{{ $s }}" height="{{ $s }}" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="32" cy="32" r="30" fill="#EEF7F0" stroke="#95C7A3" stroke-width="2"/>
            <ellipse cx="22" cy="46" rx="4" ry="3.5" fill="#82C99A"/>
            <ellipse cx="40" cy="46" rx="4" ry="3.5" fill="#82C99A"/>
            <circle cx="49" cy="34" r="6.5" fill="#82C99A"/>
            <circle cx="51" cy="32.5" r="1.8" fill="#1E2D26"/>
            <circle cx="50.5" cy="32" r="0.6" fill="#FFFFFF"/>
            <path d="M48 36.5C49.5 37.8 51.5 37.8 53 36.5" stroke="#2D5A3D" stroke-width="1.4" stroke-linecap="round"/>
            <path d="M15 39C15 27 22 21 32 21C41 21 46 27 46 39H15Z" fill="#529E6E"/>
            <path d="M13 39H48C48 42.5 45 44 31 44C17 44 13 42.5 13 39Z" fill="#F3C87B"/>
            <circle cx="31" cy="30" r="4.5" fill="#77BE8E" stroke="#3D7B53" stroke-width="1.4"/>
            <path d="M22 35L26 32M36 32L40 35" stroke="#3D7B53" stroke-width="1.4" stroke-linecap="round"/>
        </svg>
        @break

    @case('love-kitty')
        {{-- Cute Kitty Hugging a Pink Heart --}}
        <svg width="{{ $s }}" height="{{ $s }}" viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="48" cy="48" r="44" fill="#FDF0F4" stroke="#F3C87B" stroke-width="2.5"/>
            <path d="M28 38L25 21L39 30C42 29 45 28.5 48 28.5C51 28.5 54 29 57 30L71 21L68 38C71 42 73 47 73 53C73 66 62 74 48 74C34 74 23 66 23 53C23 47 25 42 28 38Z" fill="#FFE6EB" stroke="#E5A9B8" stroke-width="2"/>
            <path d="M29.5 34L28 24.5L36.5 30" fill="#F7A8BA"/>
            <path d="M66.5 34L68 24.5L59.5 30" fill="#F7A8BA"/>
            <circle cx="38" cy="46" r="3.2" fill="#4A1428"/>
            <circle cx="58" cy="46" r="3.2" fill="#4A1428"/>
            <circle cx="37" cy="44.8" r="1.1" fill="#FFFFFF"/>
            <circle cx="57" cy="44.8" r="1.1" fill="#FFFFFF"/>
            <ellipse cx="31.5" cy="51.5" rx="4" ry="2.3" fill="#F79BB0" opacity="0.65"/>
            <ellipse cx="64.5" cy="51.5" rx="4" ry="2.3" fill="#F79BB0" opacity="0.65"/>
            <path d="M46 50H50L48 52.8L46 50Z" fill="#D95375"/>
            <path d="M48 72C48 72 34 63.5 34 55.5C34 51.5 37.2 48.5 41 48.5C43.8 48.5 46.5 50 48 52.4C49.5 50 52.2 48.5 55 48.5C58.8 48.5 62 51.5 62 55.5C62 63.5 48 72 48 72Z" fill="#E11D48" stroke="#FFFDF8" stroke-width="2"/>
        </svg>
        @break

    @case('medal-pup')
        {{-- Happy Puppy with Gold Adoption Medal --}}
        <svg width="{{ $s }}" height="{{ $s }}" viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="48" cy="48" r="44" fill="#FDF6EC" stroke="#F3C87B" stroke-width="2.5"/>
            <ellipse cx="24" cy="44" rx="8.5" ry="16" transform="rotate(14 24 44)" fill="#9E6E4B"/>
            <ellipse cx="72" cy="44" rx="8.5" ry="16" transform="rotate(-14 72 44)" fill="#9E6E4B"/>
            <circle cx="48" cy="45" r="22" fill="#E8C294"/>
            <ellipse cx="48" cy="53" rx="13" ry="10" fill="#FFF8EE"/>
            <circle cx="38.5" cy="42" r="3.2" fill="#3B1526"/>
            <circle cx="57.5" cy="42" r="3.2" fill="#3B1526"/>
            <circle cx="37.6" cy="40.8" r="1.1" fill="#FFFFFF"/>
            <circle cx="56.6" cy="40.8" r="1.1" fill="#FFFFFF"/>
            <ellipse cx="48" cy="49" rx="4.5" ry="3" fill="#3B281E"/>
            <path d="M43 54.5C45 57 47 57 48 54.5C49 57 51 57 53 54.5" stroke="#5A3D2B" stroke-width="2.2" stroke-linecap="round"/>
            <path d="M36 65L48 71L60 65" stroke="#631B37" stroke-width="4" stroke-linecap="round"/>
            <circle cx="48" cy="75" r="7.5" fill="#F3C87B" stroke="#8B5E3C" stroke-width="1.8"/>
            <path d="M48 71L49.5 74L52.8 74.4L50.4 76.6L51 79.8L48 78.2L45 79.8L45.6 76.6L43.2 74.4L46.5 74L48 71Z" fill="#631B37"/>
        </svg>
        @break

    @case('happy-pets')
        {{-- Cute Cat & Puppy Duo --}}
        <svg width="{{ $s }}" height="{{ $s }}" viewBox="0 0 112 88" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <ellipse cx="56" cy="76" rx="44" ry="7" fill="#F2E2E7"/>
            {{-- Puppy on left --}}
            <ellipse cx="20" cy="45" rx="6" ry="12" transform="rotate(14 20 45)" fill="#8D5B3A"/>
            <ellipse cx="52" cy="45" rx="6" ry="12" transform="rotate(-14 52 45)" fill="#8D5B3A"/>
            <circle cx="36" cy="46" r="17" fill="#E8C294"/>
            <ellipse cx="36" cy="52" rx="10" ry="7.5" fill="#FFF8EE"/>
            <circle cx="29.5" cy="43.5" r="2.4" fill="#233D32"/>
            <circle cx="42.5" cy="43.5" r="2.4" fill="#233D32"/>
            <ellipse cx="36" cy="49" rx="3.2" ry="2.2" fill="#3B281E"/>
            <path d="M32 53C33.5 55 35 55 36 53C37 55 38.5 55 40 53" stroke="#5A3D2B" stroke-width="1.8" stroke-linecap="round"/>
            {{-- Kitty on right --}}
            <path d="M62 39L60 25L71 33C73 32.3 75.5 32 78 32C80.5 32 83 32.3 85 33L96 25L94 39C96.5 42.2 98 46 98 50C98 60 89 66 78 66C67 66 58 60 58 50C58 46 59.5 42.2 62 39Z" fill="#F7D5A8"/>
            <path d="M63.5 36L62.5 28L69 33" fill="#F7A8A8"/>
            <path d="M92.5 36L93.5 28L87 33" fill="#F7A8A8"/>
            <circle cx="71" cy="48" r="2.4" fill="#233D32"/>
            <circle cx="85" cy="48" r="2.4" fill="#233D32"/>
            <path d="M76 51.5H80L78 54L76 51.5Z" fill="#D97A76"/>
            <path d="M74 55.5C75.2 57 76.8 57 78 55.2C79.2 57 80.8 57 82 55.5" stroke="#5A3D2B" stroke-width="1.6" stroke-linecap="round"/>
            {{-- Floating Heart --}}
            <path d="M56 24C56 24 49 19.5 49 15C49 12.8 50.8 11 53 11C54.4 11 55.5 11.8 56 12.9C56.5 11.8 57.6 11 59 11C61.2 11 63 12.8 63 15C63 19.5 56 24 56 24Z" fill="#E11D48"/>
        </svg>
        @break

    @case('welcome-parade')
        {{-- Super Cute Trio: Puppy, Kitty & Bunny with Hearts and Stars --}}
        <svg width="{{ $s }}" height="{{ round($s * 0.78) }}" viewBox="0 0 180 140" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <ellipse cx="90" cy="126" rx="76" ry="10" fill="#F3C87B" fill-opacity="0.28"/>
            {{-- Bunny on left --}}
            <ellipse cx="36" cy="48" rx="6" ry="15" transform="rotate(-10 36 48)" fill="#FFFDF9" stroke="#E5D5C3" stroke-width="1.5"/>
            <ellipse cx="54" cy="48" rx="6" ry="15" transform="rotate(10 54 48)" fill="#FFFDF9" stroke="#E5D5C3" stroke-width="1.5"/>
            <ellipse cx="36" cy="49" rx="3" ry="9" transform="rotate(-10 36 49)" fill="#F7B8B8"/>
            <ellipse cx="54" cy="49" rx="3" ry="9" transform="rotate(10 54 49)" fill="#F7B8B8"/>
            <ellipse cx="45" cy="82" rx="22" ry="20" fill="#FFFDF9" stroke="#E5D5C3" stroke-width="1.5"/>
            <circle cx="37" cy="79" r="2.8" fill="#233D32"/>
            <circle cx="53" cy="79" r="2.8" fill="#233D32"/>
            <circle cx="36.2" cy="78" r="1" fill="#FFFFFF"/>
            <circle cx="52.2" cy="78" r="1" fill="#FFFFFF"/>
            <ellipse cx="31" cy="84" rx="3.8" ry="2.2" fill="#F7A8A8" opacity="0.7"/>
            <ellipse cx="59" cy="84" rx="3.8" ry="2.2" fill="#F7A8A8" opacity="0.7"/>
            <ellipse cx="45" cy="83" rx="2.4" ry="1.6" fill="#EB8C95"/>
            <path d="M41.5 86.5C42.8 88 44 88 45 86.4C46 88 47.2 88 48.5 86.5" stroke="#7A5A4A" stroke-width="1.7" stroke-linecap="round"/>

            {{-- Puppy on right --}}
            <ellipse cx="114" cy="76" rx="7" ry="15" transform="rotate(14 114 76)" fill="#8D5B3A"/>
            <ellipse cx="154" cy="76" rx="7" ry="15" transform="rotate(-14 154 76)" fill="#8D5B3A"/>
            <circle cx="134" cy="78" r="22" fill="#E8C294" stroke="#C89B68" stroke-width="1.5"/>
            <ellipse cx="134" cy="86" rx="12" ry="9.5" fill="#FFF8EE"/>
            <circle cx="126" cy="75" r="2.9" fill="#233D32"/>
            <circle cx="142" cy="75" r="2.9" fill="#233D32"/>
            <circle cx="125.2" cy="74" r="1" fill="#FFFFFF"/>
            <circle cx="141.2" cy="74" r="1" fill="#FFFFFF"/>
            <ellipse cx="120" cy="80.5" rx="3.5" ry="2" fill="#F4A09C" opacity="0.65"/>
            <ellipse cx="148" cy="80.5" rx="3.5" ry="2" fill="#F4A09C" opacity="0.65"/>
            <ellipse cx="134" cy="81.5" rx="4" ry="2.8" fill="#3B281E"/>
            <path d="M129 86.5C131 89 133 89 134 86.5C135 89 137 89 139 86.5" stroke="#5A3D2B" stroke-width="1.9" stroke-linecap="round"/>
            <path d="M131.5 88.2C131.5 92 136.5 92 136.5 88.2" fill="#F08B8B"/>

            {{-- Center Hero Kitty --}}
            <path d="M68 62L65 40L81 52C84 51 87 50.5 90 50.5C93 50.5 96 51 99 52L115 40L112 62C116 66.5 118 72 118 78C118 93 106 102 90 102C74 102 62 93 62 78C62 72 64 66.5 68 62Z" fill="#F7D5A8" stroke="#D9A76A" stroke-width="1.8"/>
            <path d="M70 58L68.5 46L78 53" fill="#F7A8A8"/>
            <path d="M110 58L111.5 46L102 53" fill="#F7A8A8"/>
            <ellipse cx="80" cy="75" rx="3.3" ry="3.8" fill="#233D32"/>
            <ellipse cx="100" cy="75" rx="3.3" ry="3.8" fill="#233D32"/>
            <circle cx="79" cy="73.6" r="1.2" fill="#FFFFFF"/>
            <circle cx="99" cy="73.6" r="1.2" fill="#FFFFFF"/>
            <ellipse cx="73" cy="81" rx="4.2" ry="2.4" fill="#F4A09C" opacity="0.72"/>
            <ellipse cx="107" cy="81" rx="4.2" ry="2.4" fill="#F4A09C" opacity="0.72"/>
            <path d="M87.5 80H92.5L90 83.2L87.5 80Z" fill="#D97A76"/>
            <path d="M84.5 85.2C86.2 87.2 88.5 87.2 90 85C91.5 87.2 93.8 87.2 95.5 85.2" stroke="#5A3D2B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M58 78H67M59 83H67M122 78H113M121 83H113" stroke="#8B5E3C" stroke-width="1.5" stroke-linecap="round" opacity="0.65"/>

            {{-- Floating Hearts & Sparkle Stars --}}
            <path d="M90 30C90 30 81 24.5 81 18.8C81 16 83.2 13.8 86 13.8C87.8 13.8 89.3 14.8 90 16.2C90.7 14.8 92.2 13.8 94 13.8C96.8 13.8 99 16 99 18.8C99 24.5 90 30 90 30Z" fill="#FB7185"/>
            <path d="M26 24L28 28.5L32.8 29.2L29.3 32.5L30.2 37.2L26 34.9L21.8 37.2L22.7 32.5L19.2 29.2L24 28.5Z" fill="#F3C87B"/>
            <path d="M154 26L155.8 29.8L160 30.4L157 33.3L157.7 37.5L154 35.5L150.3 37.5L151 33.3L148 30.4L152.2 29.8Z" fill="#F3C87B"/>
            <circle cx="64" cy="22" r="3" fill="#86EFAC"/>
            <circle cx="118" cy="20" r="2.5" fill="#FDE68A"/>
        </svg>
        @break

    @default
        {{-- Cute Paw-Heart Emblem --}}
        <svg width="{{ $s }}" height="{{ $s }}" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
            <circle cx="10.5" cy="11.5" r="2.7" fill="currentColor"/>
            <circle cx="18" cy="8.5" r="2.9" fill="currentColor"/>
            <circle cx="25.5" cy="11.5" r="2.7" fill="currentColor"/>
            <circle cx="28.5" cy="17.5" r="2.2" fill="currentColor" opacity="0.85"/>
            <circle cx="7.5" cy="17.5" r="2.2" fill="currentColor" opacity="0.85"/>
            <path d="M18 14.5C13.8 14.5 10.6 17.5 10.6 21.4C10.6 25.1 14.2 27.6 18 29.4C21.8 27.6 25.4 25.1 25.4 21.4C25.4 17.5 22.2 14.5 18 14.5Z" fill="currentColor"/>
            <path d="M18 25C16.2 23.9 14.8 22.6 14.8 21C14.8 20 15.6 19.2 16.5 19.2C17.1 19.2 17.7 19.6 18 20.2C18.3 19.6 18.9 19.2 19.5 19.2C20.4 19.2 21.2 20 21.2 21C21.2 22.6 19.8 23.9 18 25Z" fill="#F3C87B"/>
        </svg>
@endswitch
