<x-layouts.admin>

    <div class="p-6">

        <h1 class="text-2xl font-bold mb-4">
            Dashboard Admin
        </h1>

        <div class="card bg-base-100 shadow-sm">
            <div class="card-body">

                <h2 class="card-title">
                    Selamat datang, {{ auth()->user()->name }}!
                </h2>

                <p>
                    Sistem Ticketing BengTix
                </p>

            </div>
        </div>

    </div>

</x-layouts.admin>