<x-layouts.app>

    {{-- Hero Section --}}
    <div class="hero bg-blue-900 min-h-[400px]">

        <div class="hero-content text-center text-white">

            <div class="max-w-4xl">

                <h1 class="text-5xl font-bold">

                    Hi, Amankan Tiketmu yuk.

                </h1>

                <p class="py-6">

                    BengTix: Beli tiket, auto asik.

                </p>

            </div>

        </div>

    </div>

    {{-- Event Section --}}
    <section class="max-w-7xl mx-auto py-12 px-6">

        <div class="flex flex-wrap justify-between items-center gap-4 mb-8">

            <h2 class="text-2xl font-black uppercase italic">

                Event

            </h2>

            {{-- Category Filter --}}
            <div class="flex flex-wrap gap-2">

                <x-user.category-pill :href="route('home')" :label="'Semua'" :active="!request('kategori')" />

                @foreach ($categories as $kategori)

                    <x-user.category-pill :href="route('home', ['kategori' => $kategori->id])" :label="$kategori->nama"
                        :active="request('kategori') == $kategori->id" />

                @endforeach

            </div>

        </div>

        {{-- Event Card --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            @forelse ($events as $event)

                <x-user.event-card :title="$event->judul" :date="$event->tanggal_waktu" :location="$event->lokasi"
                    :price="$event->tikets_min_harga" :image="$event->gambar" :href="route('events.show', $event)" />

            @empty

                <div class="col-span-full text-center py-10 text-gray-500">

                    Tidak ada event tersedia.

                </div>

            @endforelse

        </div>

    </section>

</x-layouts.app>