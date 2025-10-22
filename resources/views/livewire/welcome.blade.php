<div class="w-full h-full flex justify-center align-middle items-center flex-col flex-1">
  <x-card title="Başlangıç" class="max-w-md h-[500px] ">
    <div class="flex flex-col h-full ">
      <p class="text-sm">Devam etmek için kullanmak istediğiniz yolu seçin</p>
      <div class="flex-1 p-4 mt-4 max-h-[500px] w-full h-full overflow-y-auto border rounded-sm border-gray-200 grow">
        @foreach($paths as $path)
        <x-list-item :item="$path" value="name" wire:dblclick="openFolder({{ $path->id  }})"
           class="bg-base-200 hover:bg-base-300 cursor-pointer">
          <x-slot:actions>
            <x-button icon="o-trash" class="btn btn-error btn-sm" wire:confirm="Bu kaydı silmek istediğinize emin misiniz?" 
              wire:click="delete({{  $path->id }})" spinner />
            <a href="folder/{{ $path->id }}" class="btn btn-success btn-sm">
              <x-icon name="o-folder-open"></x-icon>
            </a>
          </x-slot:actions>
        </x-list-item>
        @endforeach
      </div>
    </div>
    <x-slot:actions separator>
      <a href="{{  route('setup') }}" class="btn btn-info btn-sm">Yeni yol ekle</a>
    </x-slot:actions>
  </x-card>
</div>