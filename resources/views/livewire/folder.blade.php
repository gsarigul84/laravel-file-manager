<div>
  <div class="navbar bg-base-100 shadow-sm gap-2 z-100 justify-between">
    <a href="{{  route('welcome') }}" class="btn btn-primary btn-sm">Anasayfa</a>
    <div class="flex gap-2">
      <x-dropdown label="Yeni/Yükle" class="btn-success btn-sm" right>
        <x-menu-item title="Dosya yükle" icon="m-arrow-up-tray" @click="$wire.dosya_yukle_modal = true;" />
        <x-menu-item title="Klasör yükle" icon="m-arrow-up-tray" @click="$wire.klasor_yukle_modal = true;" />
        <x-menu-item title="Yeni klasör oluştur" icon="o-folder-plus" @click="$wire.yeni_klasor_modal = true;" />
        <x-menu-item title="Yeni dosya oluştur" icon="o-document-plus" @click="$wire.yeni_dosya_modal = true;" />
      </x-dropdown>
      <x-dropdown label="Dosya işlemleri" class="btn-warning btn-sm" right>
        <x-menu-item title="Kopyala" icon="o-document-duplicate" @click="$wire.kopyala_modal = true;" />
        <x-menu-item title="Taşı" icon="o-arrow-up-on-square-stack" @click="$wire.tasima_modal = true" />
        <x-menu-item title="Sil" icon="o-trash" wire:confirm="Seçili dosyaları silmek istediğinize emin misiniz?"
          wire:click="seciliDosyalariSil()" />
        <x-menu-item title="Yeniden adlandır" icon="o-pencil" @click="$wire.yeniden_adlandir_modal = true;" />
      </x-dropdown>
    </div>
  </div>
  <div class="p-4"></div>
  <div class="grow">
    <x-card>
      <x-slot:title>
        <div class="flex gap-2 align-middle items-center">
          <span class="text-red-600">{{ $folder->name }}:</span>
          <div class="breadcrumbs text-sm">
            <ul>
              @foreach($this->breadCrumbs as $bc)
              <li><a wire:dblclick="openDirectory('{{ $bc['path'] }}')" title="{{ $bc['path'] }}">{{ $bc['name'] }}</a>
              </li>
              @endforeach
            </ul>
          </div>
        </div>
      </x-slot:title>
      <x-slot:menu>
        <div class="join" >
          <x-button class="btn-default btn-sm join-item" wire:click="dispatch('deselect-all')"  title="Seçimleri temizle">
            <x-icon name="o-square-2-stack"></x-icon>
          </x-button>
          <x-button class="btn-default btn-sm join-item" wire:click="dispatch('select-all')" title="Tümünü seç">
            <x-icon name="s-square-2-stack"></x-icon>
          </x-button>
        </div>
        <div class="join">
          <x-button @class([ ' btn-default btn-sm join-item' , 'btn-active'=> $displayType == 'list'
            ]) wire:click="setDisplay('list')" >
            <x-icon name="o-list-bullet"></x-icon>
          </x-button>
          <x-button @class([ 'btn-default btn-sm join-item' , 'btn-active'=> $displayType == 'grid'
            ])
            wire:click="setDisplay('grid')">
            <x-icon name="o-squares-2x2"></x-icon>
          </x-button>
        </div>
        <x-button class="btn-default btn-sm justify-self-end" wire:click="refresh">
          <x-icon name="c-arrow-path" />
          Yenile
        </x-button>
      </x-slot:menu>
      <div wire:loading.class="opacity-50">
        @if($currentPath != '/')
        <x-list-item :item="[]" wire:dblclick="openDirectory('{{ $folder->path }}')" title="Kök dizine dön"
          class="cursor-pointer text-red-400 hover:bg-base-300">
          <x-slot:avatar>
            <x-icon name="o-home"></x-icon>
          </x-slot:avatar>
          <x-slot:value>
            /
          </x-slot:value>
        </x-list-item>
        <x-list-item :item="[]" wire:dblclick="goUp" title="Bir üst klasöre çık"
          class="cursor-pointer text-red-400 hover:bg-base-300">
          <x-slot:avatar>
            <x-icon name="o-folder-open"></x-icon>
          </x-slot:avatar>
          <x-slot:value>
            ..
          </x-slot:value>
        </x-list-item>
        @endif
        @if($displayType == 'list')
        @foreach($files as $index=>$f)
          <x-list-item-holder :$f :$index />
        @endforeach
        @else
        <div class="grid grid-cols-4">
          @foreach($files as $f)
          <x-grid-list-holder :f="$f" :$index />
          @endforeach
        </div>
        @endif
      </div>
    </x-card>
  </div>
  <!-- Modals... -->

  <!-- Yeni klasör -->
  <x-modal wire:model="yeni_klasor_modal" title="Yeni klasör"
    subtitle="Yeni klasör `{{  $currentPath }}` altında oluşturulacaktır" persistent>
    <div class="bg-base-100 py-4">
      <x-input wire:model="yeni_klasor_adi" label="Klasör adı" />
    </div>
    <x-slot:actions>
      <x-button label="Vazgeç" @click="$wire.yeni_klasor_modal = false; $wire.yeni_klasor_adi = '';" />
      <x-button label="Oluştur" class="btn-primary" wire:confirm="Bu klasörü oluşturmak istediğinize emin misiniz?"
        wire:click="klasorOlustur" />
    </x-slot:actions>
  </x-modal>

  <!-- Yeni dosya -->
  <x-modal wire:model="yeni_dosya_modal" title="Yeni dosya"
    subtitle="Yeni dosya `{{  $currentPath }}` altında oluşturulacaktır" persistent>
    <div>
      <x-input wire:model="yeni_dosya_adi" label="Dosya adı" />
      <x-select wire:model="yeni_dosya_tipi" label="Dosya tipi" :options="$yeni_dosya_tipleri" />
    </div>
    <x-slot:actions>
      <x-button label="Vazgeç" @click="$wire.yeni_dosya_modal = false; $wire.yeni_dosya_adi = '';" />
      <x-button label="Oluştur" class="btn-primary" wire:confirm="Bu dosyayı oluşturmak istediğinize emin misiniz?"
        wire:click="dosyaOlustur" />
    </x-slot:actions>
  </x-modal>
  
  <!-- Dosya yükle -->
  <x-modal wire:model="dosya_yukle_modal" title="Dosya yükle"
    subtitle="Dosyalar `{{  $currentPath }}` altına yüklenecektir" persistent>
    <div class="bg-base-100 py-4">
        <x-file wire:model="yuklenecek_dosyalar" label="Yüklenecek dosyalar" multiple
          accept=".pdf, .xls, .xlsx, .csv, .doc, .docx, .ppt, .pptx, .txt, .jpg, .jpeg, .png, .gif, .bmp, .tiff, .webp, .zip, .rar" />
    </div>
    <x-slot:actions>
      <x-button label="Vazgeç" @click="$wire.dosya_yukle_modal = false; $wire.yuklenecek_dosyalar = [];" />
      <x-button label="Yükle" class="btn-primary" wire:confirm="Yükleme işlemini gerçekleştirmek istediğinize emin misiniz?"
        wire:click="dosyaYukle" />
    </x-slot:actions>
  </x-modal>
  <!-- Klasör yükle -->
  <x-modal wire:model="klasor_yukle_modal" title="Dosya yükle" persistent
    subtitle="Seçili klasörün altındaki dosyaların tamamı (alt klasörlerdekiler dahil) `{{  $currentPath }}` altına yüklenecektir. "
  >
  <p class="text-sm text-error">
    Çakışan dosya isimleri olursa, veri kaybı olmaması açısından, ilgili dosyalar yüklenmeyecektir!
  </p>
  <div class="bg-base-100 py-4 flex flex-col gap-4" x-data="{
      files: [],
      dosyaSec($evt){
        this.files = Array.from($evt.target.files);
      },
      topluDosyaYukle(){
        $wire.uploadMultiple('yuklenecek_klasor_dosyalari', this.files);
      }
  }">
      <x-file x-on:change="dosyaSec" label="Yüklenecek klasör" webkitdirectory />
      <x-button @click="topluDosyaYukle" label="Yükle" class="btn-primary w-full" />
  </div>
  <x-slot:actions>
    <x-button label="Vazgeç" @click="$wire.klasor_yukle_modal = false;
      $wire.yuklenecek_klasor = '';
      $wire.yuklenecek_klasor_dosyalari = '';"
    />
  </x-slot:actions>
</x-modal>

  <!-- Taşı -->

  <x-modal wire:model="tasima_modal" title="Dosya taşıma"  persistent>
    <div>
      <x-input wire:model="tasima_hedef_klasoru" label="Klasör yolu" >
        <x-slot:append>
          <x-button label="Seç" wire:click="tasimaHedefKlasorSec" class="join-item btn-primary" />
        </x-slot:append>
      </x-input>
    </div>
    <x-slot:actions>
      <x-button label="Vazgeç" @click="$wire.tasima_modal = false; $wire.tasima_hedef_klasoru = '';" />
      <x-button label="Seçili dosyaları taşı" class="btn-primary" wire:confirm="Seçili dosyaları taşımak istediğinize emin misiniz?"
        wire:click="seciliDosyalariTasi" />
    </x-slot:actions>
  </x-modal>
  
  <!-- Yeniden adlandır -->
  <x-modal wire:model="yeniden_adlandir_modal" title="Yeniden adlandır" persistent box-class=" max-w-5xl">
    <div>
      <p class="text-sm">
        Yeni dosya isimlerini girin. Uzantılar asıl dosyaların uzantıları olarak kalacaktır.
        <strong class="text-error">Eğer çakışan dosya ismi olur ise yeniden adlandırma o dosya için
          gerçekleşmeyecektir!</strong>
      </p>
      <div class="flex flex-col gap-4 py-4">
        @foreach($this->selectedFiles as $i=>$f)
        <div class="join w-full flex gap-2">
          <span class="join-item">
            <x-file-icon type="{{ $f['iconType'] }}" />
          </span>
          <span class="join-item bg-base-200 w-lg">
            {{ $f['name'] }}
            @if($f['iconType'] == 'folder')
            <strong class="text-sm text-error">(Klasör!)</strong>
            @endif
          </span>
          <x-input class="join-item  w-lg" wire:model="yeni_dosya_adlari.{{ $i }}" />
        </div>
        @endforeach
      </div>
    </div>
    <x-slot:actions>
      <x-button label="Vazgeç" @click="$wire.yeniden_adlandir_modal = false;" />
      <x-button label="Yeniden adlandır" class="btn-primary" wire:confirm="Yeniden adlandırma gerçekleştirilsin mi?"
        wire:click="yenidenAdlandir" />
    </x-slot:actions>
  </x-modal>
  <!-- Kopyala -->

  <x-modal wire:model="kopyala_modal" title="Kopyala" persistent box-class=" max-w-5xl">
    <div>
      <p class="text-sm">
        Yeni dosya isimlerini girin. Uzantılar asıl dosyaların uzantıları olarak kalacaktır.
      <ul class="text-error text-sm">
        <li>Eğer çakışan dosya ismi olur ise kopyalama o dosya için gerçekleşmeyecektir!</li>
        <li>Klasörler bu yolla kopyalanamaz</li>
      </ul>
      </p>
      <div class="flex flex-col gap-4 py-4">
        @foreach($this->selectedFiles as $i=>$f)
        <div class="join w-full flex gap-2">
          <span class="join-item">
            <x-file-icon type="{{ $f['iconType'] }}" />
          </span>
          <span class="join-item bg-base-200 w-lg">
            {{ $f['name'] }}
            @if($f['iconType'] == 'folder')
            <strong class="text-sm text-error">(Klasör!)</strong>
            @endif
          </span>
          <div class="w-lg join-item">
            @if($f['type'] == 'directory')
            <span class="text-warning">Klasörler bu yolla kopyalanamaz!</span>
            @else
            <x-input class="w-full" wire:show="$f['type'] != 'directory'"
              wire:model="kopyalanacak_yeni_dosya_adlari.{{ $i }}" />
            @endif
          </div>
        </div>
        @endforeach
      </div>
    </div>
    <x-slot:actions>
      <x-button label="Vazgeç" @click="$wire.kopyala_modal = false;" />
      <x-button label="Kopyala" class="btn-primary" wire:confirm="Yeniden adlandırma gerçekleştirilsin mi?"
        wire:click="dosyalariKopyala" />
    </x-slot:actions>
  </x-modal>


</div>