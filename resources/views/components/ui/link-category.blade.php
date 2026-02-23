<a {{ $attributes }} wire:navigate
    class="data-current:bg-orange-500 data-current:text-white data-current:border-orange-500 rounded-lg px-3 py-2 text-sm border-1 border-gray-200 flex justify-between items-center gap-2 hover:bg-purple-500 hover:text-white hover:border-purple-500 transition-colors duration-300">{{ $slot }}</a>
