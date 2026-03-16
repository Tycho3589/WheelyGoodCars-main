<x-app-layout>
    <div class="min-h-screen flex items-center justify-center">
        <div class="w-full max-w-md px-4">

            <form method="POST" action="{{ route('offercar.step1') }}">
                @csrf
                <div class="flex border-2 border-gray-800 rounded overflow-hidden shadow-lg">
                    
                    <div class="bg-white border-r-2 border-gray-800 px-4 flex items-center justify-center">
                        <span class="font-bold text-gray-800 text-lg">NL</span>
                    </div>
                    
                    <input type="text" name="license_plate"
                        placeholder="AA-BB-12"
                        value="{{ old('license_plate') }}"
                        class="flex-1 text-center text-2xl font-bold tracking-widest uppercase border-none focus:ring-0 py-4 bg-white"
                        style="font-family: 'Courier New', monospace;"
                        required>
                    
                    <button type="submit"
                        class="bg-white border-l-2 border-gray-800 px-6 font-bold text-gray-800 hover:bg-gray-100">
                        Go!
                    </button>
                </div>

                @error('license_plate')
                    <p class="text-red-500 text-sm mt-2 text-center">{{ $message }}</p>
                @enderror
            </form>

        </div>
    </div>
</x-app-layout>