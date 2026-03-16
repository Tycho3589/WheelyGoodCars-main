<x-app-layout>
    <div class="py-12">
        <div class="max-w-5xl mx-auto px-4">

            <h1 class="text-3xl font-light text-gray-600 mb-6">Mijn aanbod</h1>

            @if(session('success'))
                <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="border border-gray-300 rounded overflow-hidden">
                @forelse($cars as $car)
                    <div class="flex items-center gap-4 p-4 border-b border-gray-200 hover:bg-gray-50">

                        <!-- Foto placeholder -->
                        <div class="w-24 h-16 bg-gray-200 rounded flex items-center justify-center text-gray-400 text-xs shrink-0">
                            100 x 100
                        </div>

                        <!-- Kenteken + status -->
                        <div class="w-36 shrink-0">
                            <div class="flex border-2 border-gray-800 rounded overflow-hidden mb-1">
                                <div class="bg-white border-r border-gray-800 px-1 flex items-center justify-center text-xs font-bold">NL</div>
                                <div class="flex-1 text-center text-sm font-bold tracking-wider py-1 bg-white" style="font-family: 'Courier New', monospace;">
                                    {{ $car->license_plate }}
                                </div>
                            </div>
                            @if($car->sold_at)
                                <span class="text-xs text-gray-500 border border-gray-400 rounded px-2 py-0.5">verkocht</span>
                            @else
                                <span class="text-xs text-gray-500 border border-gray-400 rounded px-2 py-0.5">te koop</span>
                            @endif
                        </div>

                        <!-- Prijs -->
                        <div class="w-28 font-mono font-semibold shrink-0">
                            €{{ number_format($car->price, 2) }}
                        </div>

                        <!-- Merk / Model / Jaar -->
                        <div class="flex-1 font-semibold">
                            {{ $car->make }} {{ $car->model }} {{ $car->production_year }}
                        </div>

                        <!-- Tags -->
                        <div class="flex flex-wrap gap-1">
                            @foreach($car->tags as $tag)
                                <span class="border border-gray-400 rounded-full px-2 py-0.5 text-xs text-gray-600">
                                    {{ $tag->name }}
                                </span>
                            @endforeach
                        </div>

                        <!-- Acties -->
                        <div class="shrink-0">
                            <form method="POST" action="{{ route('cars.destroy', $car->id) }}"
                                onsubmit="return confirm('Weet je zeker dat je deze auto wilt verwijderen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 text-sm">
                                    Verwijderen
                                </button>
                            </form>
                        </div>

                    </div>
                @empty
                    <div class="p-8 text-center text-gray-400">
                        Je hebt nog geen auto's aangeboden.
                        <a href="{{ route('offers.offerStep1') }}" class="text-blue-600 hover:underline ml-1">Voeg er een toe →</a>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>