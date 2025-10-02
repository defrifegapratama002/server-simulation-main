<?php

    namespace App\Livewire;

    use Livewire\Component;
    use App\Models\Cpu;
    use App\Models\Motherboard;
    use App\Models\Ram;
    use App\Models\Storage;

    class ComponentSelectionModal extends Component
    {
        public string $stepKey;
        public $selectedId;
        public string $label;
        public $options;
        public array $stepsConfig;

        public function mount(string $stepKey, $selectedId = null)
        {
            $this->stepKey = $stepKey;
            $this->selectedId = $selectedId;

            // Kita ambil konfigurasi dari komponen utama (bisa juga dibuat terpusat)
            $builder = new \App\Livewire\ServerBuilder();
            $this->stepsConfig = $builder->steps;
            $this->label = $this->stepsConfig[$stepKey]['label'];
            
            // Untuk sementara, kita muat semua opsi. Nanti ini bisa dibuat lebih pintar
            // dengan menerima filter dari komponen utama.
            $modelClass = $this->stepsConfig[$stepKey]['model'];
            $this->options = $modelClass::orderBy('name')->get();
        }

        public function selectComponent($componentId)
        {
            // Kirim event ke komponen ServerBuilder bahwa sebuah komponen telah dipilih
            $this->dispatch('componentSelected', step: $this->stepKey, id: $componentId);

            // Tutup modal ini dengan mengirim event ke diri sendiri
            $this->dispatch('closeModal');
        }

        public function closeModal()
        {
            // Kirim event ke komponen ServerBuilder untuk menutup modal
            $this->dispatch('closeSelectionModal');
        }

        public function render()
        {
            return view('livewire.component-selection-modal');
        }
    }