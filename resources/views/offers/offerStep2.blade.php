<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto px-4">

            <h1 class="text-3xl font-light text-gray-600 mb-6">Nieuw aanbod</h1>

            
            <div class="flex border-2 border-gray-800 rounded overflow-hidden w-64 mb-6">
                <div class="bg-white border-r-2 border-gray-800 px-4 flex items-center justify-center">
                    <span class="font-bold text-gray-800">NL</span>
                </div>
                <div class="flex-1 text-center text-xl font-bold tracking-widest py-2 bg-white"
                    style="font-family: 'Courier New', monospace;">
                    {{ $license_plate }}
                </div>
            </div>

            <form method="POST" action="{{ route('cars.store') }}">
                @csrf
                <input type="hidden" name="license_plate" value="{{ $license_plate }}">

                
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">Merk</label>
                    <input type="text" value="{{ $car_data['merk'] ?? '' }}"
                        class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-50" readonly>
                </div>

                
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">Model</label>
                    <input type="text" value="{{ $car_data['handelsbenaming'] ?? '' }}"
                        class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-50" readonly>
                </div>

                
                <div class="grid grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Zitplaatsen</label>
                        <input type="text" value="{{ $car_data['aantal_zitplaatsen'] ?? '' }}"
                            class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-50" readonly>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Aantal deuren</label>
                        <input type="text" value="{{ $car_data['aantal_deuren'] ?? '' }}"
                            class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-50" readonly>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Massa rijklaar</label>
                        <input type="text" value="{{ $car_data['massa_rijklaar'] ?? '' }}"
                            class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-50" readonly>
                    </div>
                </div>

                
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Jaar van productie</label>
                        <input type="text" value="{{ $car_data['datum_eerste_toelating'] ? substr($car_data['datum_eerste_toelating'], 0, 4) : '' }}"
                            class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-50" readonly>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Kleur</label>
                        <input type="text" value="{{ $car_data['eerste_kleur'] ?? '' }}"
                            class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-50" readonly>
                    </div>
                </div>

                
                <div class="mb-4">
                    <label class="block text-sm text-gray-600 mb-1">Kilometerstand</label>
                    <div class="flex border border-gray-300 rounded overflow-hidden">
                        <input type="number" name="kilometers" min="0" placeholder="0"
                            class="flex-1 px-3 py-2 border-none focus:ring-0" required>
                        <span class="bg-gray-100 border-l border-gray-300 px-3 flex items-center text-gray-500 text-sm">km</span>
                    </div>
                    @error('kilometers')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                
                <div class="mb-6">
                    <label class="block text-sm text-gray-600 mb-1">Vraagprijs</label>
                    <div class="flex border border-gray-300 rounded overflow-hidden">
                        <span class="bg-gray-100 border-r border-gray-300 px-3 flex items-center text-gray-500">€</span>
                        <input type="number" name="price" step="0.01" min="0" placeholder="0.00"
                            class="flex-1 px-3 py-2 border-none focus:ring-0" required>
                    </div>
                    @error('price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full border-2 border-gray-800 text-gray-800 py-3 rounded font-medium hover:bg-gray-100">
                    Aanbod afronden
                </button>
            </form>
        </div>
    </div>
</x-app-layout>