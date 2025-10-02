<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\App;

use Livewire\Attributes\On; // <-- PENTING: Tambahkan ini

class ServerBuilder extends Component
{
    // Konfigurasi utama yang mengendalikan alur perakitan
    public array $steps = [
        'cpu' => ['model' => \App\Models\Cpu::class, 'label' => 'CPU'],
        'motherboard' => ['model' => \App\Models\Motherboard::class, 'label' => 'Motherboard', 'depends_on' => 'cpu'],
        'ram' => ['model' => \App\Models\Ram::class, 'label' => 'RAM', 'depends_on' => 'motherboard'],
        'storage' => ['model' => \App\Models\Storage::class, 'label' => 'Storage', 'depends_on' => 'motherboard'],
        'nic' => ['model' => \App\Models\Nic::class, 'label' => 'Network card (NIC)', 'depends_on' => 'motherboard'],
    ];

    // Menyimpan semua pilihan komponen (key => id)
    public array $selectedComponents = [];

    // Menyimpan pilihan dropdown untuk setiap langkah (key => collection)
    public array $options = [];

    // Menyimpan model lengkap dari item yang dipilih (key => model)
    public array $selectionDetails = [];
    
    public float $totalPrice = 0;

    // --- TAMBAHAN PENTING ---
    // Properti untuk melacak modal mana yang sedang aktif. Ini memperbaiki error sebelumnya.
    public ?string $selectingComponentKey = null;
    // -------------------------

    /**
     * Inisialisasi komponen
     */
    public function mount(): void
    {
        // Inisialisasi semua array
        foreach (array_keys($this->steps) as $key) {
            $this->selectedComponents[$key] = null;
            $this->options[$key] = collect();
            $this->selectionDetails[$key] = null;
        }

        // Muat data untuk langkah pertama (CPU)
        $this->options['cpu'] = $this->steps['cpu']['model']::orderBy('name')->get();
    }

    /**
     * Hook dinamis ini berjalan setiap kali ada perubahan di array $selectedComponents.
     * Contoh: $selectedComponents.cpu berubah, maka $key = 'cpu'
     */
    public function updatedSelectedComponents($value, $key): void
    {
        // Update detail item yang dipilih
        $this->selectionDetails[$key] = $this->steps[$key]['model']::find($value);

        // Reset semua langkah berikutnya
        $this->resetSubsequentSteps($key);

        // Tentukan langkah berikutnya yang perlu di-filter
        $nextStepKey = $this->getNextStep($key);

        if ($nextStepKey) {
            $this->filterNextStepOptions($nextStepKey);
        }
        
        $this->calculateTotalPrice();
    }

    /**
     * Menerapkan filter berdasarkan pilihan sebelumnya
     */
    private function filterNextStepOptions(string $stepKey): void
    {
        $dependencyKey = $this->steps[$stepKey]['depends_on'];
        $dependencySelection = $this->selectionDetails[$dependencyKey];

        if (!$dependencySelection) {
            $this->options[$stepKey] = collect();
            return;
        }

        $query = $this->steps[$stepKey]['model']::query();

        // Di sinilah logika PENTING untuk kompatibilitas berada
        switch ($stepKey) {
            case 'motherboard':
                $query->where('socket', $dependencySelection->socket);
                break;
            case 'ram':
                $query->where('type', $dependencySelection->ram_type);
                break;
            case 'storage':
                $query->whereIn('interface', explode(',', $dependencySelection->storage_interface));
                break;
        }

        $this->options[$stepKey] = $query->orderBy('name')->get();
    }
    
    /**
     * Menghitung total harga dari semua komponen yang dipilih
     */
    public function calculateTotalPrice(): void
    {
        $this->totalPrice = 0;
        foreach ($this->selectionDetails as $item) {
            if ($item) {
                $this->totalPrice += $item->price;
            }
        }
    }

    private function getNextStep(string $currentKey): ?string
    {
        $keys = array_keys($this->steps);
        $currentIndex = array_search($currentKey, $keys);
        return $keys[$currentIndex + 1] ?? null;
    }

    private function resetSubsequentSteps(string $currentKey): void
    {
        $keys = array_keys($this->steps);
        $currentIndex = array_search($currentKey, $keys);
        
        foreach (array_slice($keys, $currentIndex + 1) as $keyToReset) {
            $this->selectedComponents[$keyToReset] = null;
            $this->selectionDetails[$keyToReset] = null;
            $this->options[$keyToReset] = collect();
        }
    }

    // --- METHOD BARU UNTUK MENGELOLA MODAL ---

    /**
     * Method ini dipanggil oleh wire:click dari tombol "Pilih".
     */
    public function openSelectionModal(string $key): void
    {
        $this->selectingComponentKey = $key;
    }

    /**
     * Method ini "mendengarkan" event dari modal saat komponen dipilih.
     */
    #[On('componentSelected')]
    public function handleComponentSelection($step, $id)
    {
        $this->updatedSelectedComponents($id, $step);
        $this->closeSelectionModal();
    }

    /**
     * Method ini "mendengarkan" event dari modal untuk menutup dirinya sendiri.
     */
    #[On('closeSelectionModal')]
    public function closeSelectionModal()
    {
        $this->selectingComponentKey = null;
    }

    // ------------------------------------------
    
    public function render()
    {
        return view('livewire.server-builder');
    }
}