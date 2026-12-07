<div wire:init="loadData" class="p-6 space-y-4">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold tracking-tight">
            Criptomonedas (CoinStats)
        </h2>
    </div>

    <div wire:loading.delay>
    <div class="flex justify-center items-center space-x-2 text-gray-500 text-sm py-4">
    <svg class="animate-spin h-5 w-5 text-primary-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
        <path class="opacity-75" fill="currentColor"
              d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
    </svg>
</div>
    </div>

    <div wire:loading.remove>
        <div class="text-sm text-gray-500 mb-2">
            Mostrando {{ count($this->coins) }} monedas
        </div>

        <div class="overflow-x-auto w-full">
            <table class="min-w-full bg-white border border-gray-200 rounded-xl shadow-sm text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3 text-left">Icono</th>
                        <th class="px-4 py-3 text-left">Nombre</th>
                        <th class="px-4 py-3 text-left">Símbolo</th>
                        <th class="px-4 py-3 text-left">Ranking</th>
                        <th class="px-4 py-3 text-left">Precio USD</th>
                        <th class="px-4 py-3 text-left">Precio BTC</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-gray-700">
                    @forelse ($this->coins as $coin)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2">
                                <img src="{{ $coin['icon'] }}" alt="{{ $coin['name'] }}" class="h-6 w-6 rounded-full">
                            </td>
                            <td class="px-4 py-2 font-medium">{{ $coin['name'] }}</td>
                            <td class="px-4 py-2">{{ $coin['symbol'] }}</td>
                            <td class="px-4 py-2">{{ $coin['rank'] }}</td>
                            <td class="px-4 py-2">${{ number_format($coin['price'], 2) }}</td>
                            <td class="px-4 py-2">{{ number_format($coin['priceBtc'], 8) }} ₿</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-400">
                                No se encontraron datos.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
