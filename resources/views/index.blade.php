<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Beschikbare auto's</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($cars->where('sold_at', null) as $car)
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden hover:shadow-md transition">
                        <div class="bg-gray-200 h-48 flex items-center justify-center text-gray-400 text-4xl">
                            🚗
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-lg">{{ $car->make }} {{ $car->model }}</h3>
                            <p class="text-gray-500 text-sm mb-2">{{ $car->license_plate }} · {{ $car->production_year ?? '-' }}</p>
                            <div class="flex justify-between items-center mt-3">
                                <span class="text-blue-600 font-bold text-lg">€ {{ number_format($car->price, 2, ',', '.') }}</span>
                                <span class="text-gray-400 text-sm">{{ number_format($car->mileage, 0, ',', '.') }} km</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center text-gray-400 py-12">
                        Er zijn momenteel geen auto's beschikbaar.
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>