@props([
    'title',
    'date',
    'location',
    'price',
    'image',
    'href' => null
])

@php

    // Format harga Indonesia
    $formattedPrice = $price !== null
        ? 'Rp ' . number_format($price, 0, ',', '.')
        : 'Harga tidak tersedia';

    // Format tanggal Indonesia
    $formattedDate = $date
        ? \Carbon\Carbon::parse($date)
            ->locale('id')
            ->translatedFormat('d F Y, H:i')
        : 'Tanggal tidak tersedia';

    // URL gambar
    $imageUrl = $image
        ? (filter_var($image, FILTER_VALIDATE_URL)
            ? $image
            : asset($image))
        : asset('images/konser.jpeg');

@endphp

<a href="{{ $href ?? '#' }}" class="block">

    <div class="card bg-base-100 h-96 shadow-sm hover:shadow-md transition-shadow duration-300">

        <div class="h-48 overflow-hidden bg-gray-100 rounded-t-lg flex items-center justify-center">

            <img src="{{ $imageUrl }}"
                alt="{{ $title }}"
                class="max-w-full max-h-full object-contain">

        </div>

        <div class="card-body">

            <h2 class="card-title">

                {{ $title }}

            </h2>

            <p class="text-sm text-gray-500">

                {{ $formattedDate }}

            </p>

            <p class="text-sm">

                📍 {{ $location }}

            </p>

            <p class="font-bold text-lg mt-2">

                {{ $formattedPrice }}

            </p>

        </div>

    </div>

</a>