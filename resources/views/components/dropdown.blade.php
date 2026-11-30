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
    <div data-af-dropdown-trigger>
        {{ $trigger }}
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
                    const menuItem = event.target.closest('[data-af-dropdown-menu]');
                    const current = trigger?.closest('[data-af-dropdown]');

                    document.querySelectorAll('[data-af-dropdown]').forEach((dropdown) => {
                        const menu = dropdown.querySelector('[data-af-dropdown-menu]');
                        const button = dropdown.querySelector('[data-af-dropdown-trigger]');

                        if (!menu || !button) return;

                        if (dropdown === current) {
                            const opening = menu.style.display === 'none';
                            menu.style.display = opening ? 'block' : 'none';
                            button.setAttribute('aria-expanded', String(opening));
                        } else if (!menuItem) {
                            menu.style.display = 'none';
                            button.setAttribute('aria-expanded', 'false');
                        }
                    });

                    if (!trigger && !menuItem) {
                        document.querySelectorAll('[data-af-dropdown-menu]').forEach(menu => {
                            menu.style.display = 'none';
                        });
                    }
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key !== 'Escape') return;

                    document.querySelectorAll('[data-af-dropdown]').forEach(dropdown => {
                        const menu = dropdown.querySelector('[data-af-dropdown-menu]');
                        const trigger = dropdown.querySelector('[data-af-dropdown-trigger]');

                        if (menu) menu.style.display = 'none';
                        if (trigger) trigger.setAttribute('aria-expanded', 'false');
                    });
                });
            })();
        </script>
    @endpush
@endonce
