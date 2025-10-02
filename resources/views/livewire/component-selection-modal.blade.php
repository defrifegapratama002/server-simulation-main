<div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" wire:keydown.escape.window="closeModal">
        <div class="bg-white rounded-lg shadow-xl w-11/12 md:w-1/2 lg:w-1/3">
            <div class="flex justify-between items-center p-4 border-b">
                <h3 class="text-xl font-bold">Pilih {{ $label }}</h3>
                <button wire:click="closeModal" class="text-gray-500 hover:text-gray-800">&times;</button>
            </div>

            <div class="p-4 max-h-96 overflow-y-auto">
                <ul class="space-y-2">
                    @forelse($options as $option)
                        <li wire:click="selectComponent({{ $option->id }})" 
                            class="p-3 rounded-lg hover:bg-blue-100 cursor-pointer border flex justify-between items-center">
                            <span>{{ $option->name }}</span>
                            <span class="text-sm font-semibold">Rp {{ number_format($option->price, 0, ',', '.') }}</span>
                        </li>
                    @empty
                        <li class="p-3 text-gray-500">Tidak ada opsi tersedia.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>