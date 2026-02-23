@props(['bg_image' => ''])

<div {{ $attributes }} class="w-full h-55 relative group overflow-hidden rounded-lg object-cover">
    <img src="{{ asset($bg_image) }}"
        class="absolute top-0 bottom-0 object-cover h-55 w-full rounded-lg group-hover:scale-105 transition-all duration-300"
        alt="">
    <div
        class="bg-black/20 md:bg-black/30 text-white rounded-lg w-full h-auto absolute top-0 bottom-0 p-2 group-hover:bg-black/10 transition-colors duration-300 flex items-end">
        <div>
            {{ $slot }}
        </div>
    </div>
</div>
