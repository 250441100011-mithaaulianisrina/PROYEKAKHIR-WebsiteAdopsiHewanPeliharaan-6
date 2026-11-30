@props([
    'align' => 'right',
    'width' => '48',
    'contentClasses' => 'py-1 bg-white',
])

@php
    $alignmentClasses = match ($align) {
        'left' => 'left-0 origin-top-left',
        'top' => 'left-0 origin-top',
        default => 'right-0 origin-top-right',
    };

    $width = match ($width) {
        '48' => 'w-48',
        default => $width,
    };

    $dropdownId = 'af-dropdown-' . \Illuminate\Support\Str::uuid();
@endphp

<div class="relative inline-block" data-af-dropdown>
    <div>
        <button
            type="button"
            data-af-dropdown-trigger
            aria-expanded="false"
            aria-controls="{{ $dropdownId }}"
            class="focus:outline-none"
        >
            {{ $trigger }}
        </button>
    </div>

    <div
        id="{{ $dropdownId }}"
        data-af-dropdown-menu
        class="absolute z-[9999] mt-2 {{ $width }} {{ $alignmentClasses }} rounded-md shadow-lg {{ $contentClasses }}"
        style="display: none;"
    >
        <div class="rounded-md ring-1 ring-black ring-opacity-5 {{ $contentClasses }}">
            {{ $content }}
        </div>
    </div>
</div>

@once
    @push('scripts')
        <script>
            (() => {
                if (window.__animalFriendsDropdownInitialized) return;
                window.__animalFriendsDropdownInitialized = true;

                document.addEventListener('click', (event) => {
                    const trigger = event.target.closest('[data-af-dropdown-trigger]');
                    const currentDropdown = trigger?.closest('[data-af-dropdown]');

                    document.querySelectorAll('[data-af-dropdown]').forEach((dropdown) => {
                        const menu = dropdown.querySelector('[data-af-dropdown-menu]');
                        const button = dropdown.querySelector('[data-af-dropdown-trigger]');

                        if (!menu || !button) return;

                        if (dropdown === currentDropdown) {
                            const isOpen = menu.style.display !== 'none';
                            menu.style.display = isOpen ? 'none' : 'block';
                            button.setAttribute('aria-expanded', String(!isOpen));
                        } else {
                            menu.style.display = 'none';
                            button.setAttribute('aria-expanded', 'false');
                        }
                    });

                    if (!trigger && !event.target.closest('[data-af-dropdown-menu]')) {
                        document.querySelectorAll('[data-af-dropdown]').forEach((dropdown) => {
                            const menu = dropdown.querySelector('[data-af-dropdown-menu]');
                            const button = dropdown.querySelector('[data-af-dropdown-trigger]');
                            if (menu) menu.style.display = 'none';
                            if (button) button.setAttribute('aria-expanded', 'false');
                        });
                    }
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key !== 'Escape') return;

                    document.querySelectorAll('[data-af-dropdown]').forEach((dropdown) => {
                        const menu = dropdown.querySelector('[data-af-dropdown-menu]');
                        const button = dropdown.querySelector('[data-af-dropdown-trigger]');
                        if (menu) menu.style.display = 'none';
                        if (button) {
                            button.setAttribute('aria-expanded', 'false');
                            button.focus();
                        }
                    });
                });
            })();
        </script>
    @endpush
@endonce
