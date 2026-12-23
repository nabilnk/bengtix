<x-layouts.admin title="Detail Pemesanan">

    <section class="max-w-4xl mx-auto py-12 px-6">

        <div class="flex items-center justify-between mb-6">

            <h1 class="text-2xl font-bold">
                Detail Pemesanan
            </h1>

            <div class="text-sm text-gray-500">

                Order #{{ $order->id }}

                •

                {{ $order->order_date->format('d M Y H:i') }}

            </div>

        </div>

        <div class="card bg-base-100 shadow-md">

            <div class="lg:flex">

                {{-- Informasi Event --}}
                <div class="lg:w-1/3 p-4">

                    @if ($order->event?->gambar)

                        <img
                            src="{{ asset($order->event->gambar) }}"
                            alt="{{ $order->event->judul }}"
                            class="w-full object-cover mb-2" />

                    @else

                        <div class="bg-base-200 rounded-lg p-10 mb-2 text-center">

                            Gambar tidak tersedia

                        </div>

                    @endif

                    <h2 class="font-semibold text-lg">

                        {{ $order->event?->judul ?? 'Event' }}

                    </h2>

                    <p class="text-sm text-gray-500 mt-1">

                        {{ $order->event?->lokasi ?? '' }}

                    </p>

                </div>

                {{-- Detail Tiket --}}
                <div class="card-body lg:w-2/3">

                    <div class="space-y-3">

                        @foreach ($order->detailOrders as $d)

                            <div class="flex justify-between items-center">

                                <div>

                                    <div class="font-bold">

                                        {{ $d->tiket?->tipe ?? 'Tiket tidak tersedia' }}

                                    </div>

                                    <div class="text-sm text-gray-500">

                                        Qty: {{ $d->jumlah }}

                                    </div>

                                </div>

                                <div class="text-right">

                                    <div class="font-bold">

                                        Rp {{ number_format($d->subtotal_harga, 0, ',', '.') }}

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>

                    <div class="divider"></div>

                    {{-- Total Harga --}}
                    <div class="flex justify-between items-center">

                        <span class="font-bold">

                            Total

                        </span>

                        <span class="font-bold text-lg">

                            Rp {{ number_format($order->total_harga, 0, ',', '.') }}

                        </span>

                    </div>

                    <div class="sm:ml-auto sm:mt-auto sm:mr-0 mx-auto mt-3 flex gap-2">

                        <a href="{{ route('admin.histories.index') }}"
                            class="btn btn-primary">

                            Kembali ke Riwayat

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>

</x-layouts.admin>