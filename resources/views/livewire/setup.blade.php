<div class="flex flex-col items-center justify-center flex-1 p-6 h-full w-full">
  <x-card class="max-w-md w-full bg-white rounded-lg shadow-md p-6" title="Yol seçiçi" separator>
    <p class="text-gray-400 my-4 text-sm">Programı verimli kullanabilmek için klasör yolu belirlemeniz gerekmektedir.</p>

    <form wire:submit="savePath" class="space-y-4"  >
      <x-input label="Yol adı"  type="text" wire:model="name" />
      <x-input wire:model="path" label="Klasör seçiniz" type="text">
      <x-slot:append>
        <x-button label="Seç" wire:click="pickDirectory" class="join-item btn-primary" />
      </x-slot:append>
      </x-input>
      <button type="submit"
        class="btn btn-primary w-full">
        Kaydet
      </button>
    </form>

    <div class="mt-4 text-center">
      <a href="{{ route('welcome') }}?setup" class="text-blue-600 hover:text-blue-800">
        Geri dön
      </a>
    </div>
  </x-card>
</div>