<x-layouts.app>
<div class="container mx-auto p-4 sm:p-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-md">
            <h1 class="text-3xl font-bold mb-6 border-b pb-4">Rakit Server Anda</h1>

            @foreach($steps as $key => $step)
                <div class="flex items-center justify-between p-4 border-b last:border-b-0">
                    <div>
                        <h2 class="text-xl font-semibold">{{ $loop->iteration }}. {{ $step['label'] }}</h2>
                        @if($selectionDetails[$key])
                            <p class="text-gray-600 mt-1">{{ $selectionDetails[$key]->name }}</p>
                        @else
                            <p class="text-sm text-gray-500">Belum dipilih</p>
                        @endif
                    </div>
                    <div>
                        <button wire:click="openSelectionModal('{{ $key }}')" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg">
                            Pilih
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-lg shadow-md sticky top-8">
                <h2 class="text-2xl font-bold mb-4 border-b pb-3">Ringkasan Rakitan</h2>
                
                <div class="space-y-3 mb-6 text-gray-700">
                    @foreach($selectionDetails as $key => $detail)
                        <div class="flex justify-between">
                            <span class="font-semibold">{{ $steps[$key]['label'] }}:</span>
                            <span>{{ $detail->name ?? '-' }}</span>
                        </div>
                    @endforeach
                </div>
                
                <div class="border-t pt-4">
                    <div class="flex justify-between items-center text-2xl font-bold">
                        <span>Total:</span>
                        <span>Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

        @if($selectingComponentKey)
            <livewire:component-selection-modal 
                :stepKey="$selectingComponentKey" 
                :selectedId="$selectedComponents[$selectingComponentKey] ?? null" 
            />
        @endif
</div>
</x-layouts.app>