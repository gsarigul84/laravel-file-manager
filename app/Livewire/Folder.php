<?php

namespace App\Livewire;

use App\Models\FileInfo;
use App\Models\StartingPath;
use Exception;
use Illuminate\Support\Facades\File;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Mary\Traits\Toast;
use Native\Desktop\Dialog;
use Native\Desktop\Facades\Shell;

class Folder extends Component
{
  use Toast;
  use WithFileUploads;

  public StartingPath $folder;
  public $showHidden = false;
  public $sortBy = 'name';
  public $sortDir = 'asc';
  public $currentPath = '/';
  public $files = [];
  public $selection = true;
  public $displayType = 'list';
  public $tab_id;

  // Modal
  public $yeni_klasor_modal = false;
  public $yeni_klasor_adi = '';

  // Yeni dosya
  public $yeni_dosya_modal = false;

  public $yeni_dosya_adi = '';
  public $yeni_dosya_tipi = '';
  public $yeni_dosya_tipleri =  [
    ['id' => '', 'name' => 'Seçiniz'],
    ['id' => 'xlsx', 'name' => 'Excel'],
    ['id' => 'docx', 'name' => 'Word'],
    ['id' => 'pptx', 'name' => 'Powerpoint'],
    ['id' => 'txt', 'name' => 'Metin belgesi'],
  ];

  public $yeniden_adlandir_modal = false;
  public $yeni_dosya_adlari = [];

  public $kopyala_modal = false;
  public $kopyalanacak_yeni_dosya_adlari = [];


  // Dosya yükle
  public $dosya_yukle_modal = false;
  public $yuklenecek_dosyalar = [];

  // Klasör yükle
  public $klasor_yukle_modal = false;
  public $yuklenecek_klasor = "";
  public $yuklenecek_klasor_dosyalari = [];

  // Dosya taşıma
  public $tasima_modal = false;
  public $tasima_hedef_klasoru = '';




  public function mount($id)
  {
    $this->folder = StartingPath::find($id);
    $this->listDirectory($this->folder->path);
  }


  public function listDirectory(string $path)
  {
    // Validate path
    if (!$this->isDirectory($path)) {
      $this->error('Klasör yolu geçersiz', timeout: 3000);
      return;
    }

    if (!is_readable($path)) {
      $this->error('Klasör okunamadı', timeout: 3000);
      return;
    }
    $files = [];
    $handle = opendir($path);

    if ($handle === false) {
      throw new Exception("Cannot open directory: {$path}");
    }

    while (($entry = readdir($handle)) !== false) {
      // Skip current and parent directory entries
      if ($entry === '.' || $entry === '..') {
        continue;
      }

      $fullPath = $path . DIRECTORY_SEPARATOR . $entry;

      try {
        $fileInfo = FileInfo::fromPath($fullPath);
        $files[] = $fileInfo;
      } catch (Exception $e) {
        // Skip files that cannot be read (permissions, etc.)
        continue;
      }
    }

    closedir($handle);
    $this->files = $this->sortFiles($files);

    $this->currentPath = DIRECTORY_SEPARATOR . trim(str_replace($this->folder->path, '', $path), DIRECTORY_SEPARATOR);
  }

  public function isDirectory(string $path): bool
  {
    return is_dir($path);
  }

  public function goUp()
  {
    $d = explode(DIRECTORY_SEPARATOR, $this->currentPath);
    array_pop($d);
    $this->listDirectory(rtrim($this->folder->path, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, $d));
  }

  public function openDirectory($path)
  {
    $this->listDirectory($path);
  }

  public function setDisplay($type)
  {
    $this->displayType = $type;
  }

  public function refresh()
  {
    $this->listDirectory(rtrim($this->folder->path, DIRECTORY_SEPARATOR) . $this->currentPath);
  }

  public function openFile($path)
  {
    if (!file_exists($path)) {
      $this->error('Dosya bulunamadı', timeout: 3000);
      return;
      // throw new InvalidArgumentException("File does not exist: {$path}");
    }

    if (!is_file($path)) {
      $this->error('Bu bir dosya değil', timeout: 3000);
      return;
      // throw new InvalidArgumentException("Path is not a file: {$path}");
    }

    if (!is_readable($path)) {
      $this->error('Dosya okunamıyor', timeout: 3000);
      return;
      // throw new Exception("File is not readable: {$path}");
    }
    Shell::openFile($path);
  }


  private function sortFiles(array $files): array
  {
    usort($files, function (FileInfo $a, FileInfo $b) {
      if ($a->isDirectory() && !$b->isDirectory()) {
        return -1;
      }
      if (!$a->isDirectory() && $b->isDirectory()) {
        return 1;
      }
      $result = match ($this->sortBy) {
        'name' => strcasecmp($a->name, $b->name),
        'size' => $a->size <=> $b->size,
        'modified' => $a->modified <=> $b->modified,
        'type' => strcasecmp($a->extension, $b->extension),
        default => strcasecmp($a->name, $b->name)
      };
      return $this->sortDir === 'desc' ? -$result : $result;
    });
    foreach ($files as $k => $f) {
      $files[$k] = $f->toArray();
    }
    return $files;
  }

  #[On('select-all')]
  public function selectAll()
  {
    foreach ($this->files as $key => $f) {
      $this->files[$key]['selected'] = true;
    }
  }

  #[On('deselect-all')]
  public function deselectAll()
  {
    foreach ($this->files as $key => $f) {
      $this->files[$key]['selected'] = false;
    }
  }

  public function select($index)
  {
    $this->files[$index]['selected'] = !$this->files[$index]['selected'];
  }


  public function render()
  {
    return view('livewire.folder');
  }

  public function debug()
  {
    dd(collect($this->files)->filter(fn($item) => $item['selected']));
  }

  public function getCurrentFullPath()
  {
    return  DIRECTORY_SEPARATOR . trim($this->folder->path, DIRECTORY_SEPARATOR)
      . DIRECTORY_SEPARATOR . trim($this->currentPath, DIRECTORY_SEPARATOR)
      . DIRECTORY_SEPARATOR;
  }



  private function sanitizeFileName(string $name): string
  {
    // Remove or replace invalid characters
    $name = preg_replace('/[\/\\\\:*?"<>\\\'|]/', '', $name);
    $name = trim($name);

    // Remove leading dots (hidden files)
    $name = ltrim($name, '.');

    return $name;
  }

  #[Computed]
  public function selectedFiles()
  {
    return collect($this->files)->filter(fn($item) => $item['selected'] ?? false)->toArray();
  }

  #[Computed]
  public function breadCrumbs()
  {

    $separator = DIRECTORY_SEPARATOR;
    $segments = array_filter(explode($separator, $this->currentPath));
    $breadcrumbs = [
      ['name' => '/', 'path' => $this->folder->path . $separator]
    ];
    $path = '';

    foreach ($segments as $segment) {
      $path .= $separator . $segment;
      $breadcrumbs[] = [
        'name' => $segment,
        'path' => $this->folder->path . $separator . $path,
      ];
    }
    return $breadcrumbs;
  }


  // Modal işlevleri
  public function klasorOlustur()
  {
    $sanitized = $this->sanitizeFileName($this->yeni_klasor_adi);
    if (empty($sanitized)) {
      $this->addError('yeni_klasor_adi', 'Geçersiz klasör adı');
      return;
    }
    $yeni_klasor = $this->getCurrentFullPath() . $sanitized;
    if ($this->isDirectory($yeni_klasor)) {
      $this->addError('yeni_klasor_adi', 'Bu isimde bir klasör mevcut!');
      return;
    }

    $olustur = mkdir($yeni_klasor);
    if (!$olustur) {
      $this->addError('yeni_klasor_adi', 'Klasör oluşturulurken hata ile karşılaşıldı.');
      return;
    }

    $this->yeni_klasor_adi = '';
    $this->yeni_klasor_modal = false;
    $this->success('Klasör oluşturuldu');
    $this->refresh();
  }


  public function dosyaOlustur()
  {

    $this->resetValidation();
    $keys = collect($this->yeni_dosya_tipleri)->pluck('id')->flatten()->toArray();

    if (!in_array($this->yeni_dosya_tipi, $keys) || empty($this->yeni_dosya_tipi)) {
      $this->addError('yeni_dosya_tipi', 'Geçerli bir dosya tipi seçmediniz');
    }

    $sanitized = $this->sanitizeFileName($this->yeni_dosya_adi);
    if (empty($sanitized)) {
      $this->addError('yeni_dosya_adi', 'Geçersiz dosya adı');
    }

    $yeni_dosya =  $this->getCurrentFullPath() . $sanitized . '.' . $this->yeni_dosya_tipi;

    if (trim($yeni_dosya) != '.' &&  file_exists($yeni_dosya)) {
      $this->addError('yeni_dosya_adi', 'Bu isimde bir dosya mevcut!');
      return;
    }

    $olustur = file_put_contents($yeni_dosya, '');
    if ($olustur === false) {
      $this->addError('yeni_dosya_adi', 'Dosya oluşturulurken hata ile karşılaşıldı.');
      return;
    }

    $this->yeni_dosya_adi = '';
    $this->yeni_dosya_tipi = '';
    $this->yeni_dosya_modal = false;
    $this->success('Dosya oluşturuldu');
    $this->refresh();
  }

  public function yenidenAdlandir()
  {
    $selected = $this->selectedFiles();
    $cfp = $this->getCurrentFullPath();

    foreach ($this->yeni_dosya_adlari as $key => $value) {
      if (empty($value)) {
        continue;
      }
      if ($selected[$key]['type'] == 'directory') {
        if ($this->isDirectory($cfp . $value)) {
          $this->error($selected[$key]['name'] . ' ad değiştirme başarısız. Aynı isimle başka bir klasör mevcut!');
          continue;
        }
      } else {
        if (strpos($selected[$key]['name'], '.') > -1) {
          $ext = last(explode('.', $selected[$key]['name']));
          $value .= '.' . $ext;
        }
        if (file_exists($cfp . $value)) {
          $this->error($selected[$key]['name'] . ' ad değiştirme başarısız. Aynı isimle başka bir dosya mevcut!');
          continue;
        }
      }

      rename($cfp . $selected[$key]['name'], $cfp . $value);
      $errors = $this->getErrorBag()->getMessages();

      if (!empty($errors)) {
        // ??...
      }

      if (empty($errors)) {
        $this->yeni_dosya_adi = [];
        $this->yeniden_adlandir_modal = false;
        $this->refresh();
      }
    }
  }

  public function seciliDosyalariSil()
  {
    $scf = $this->selectedFiles();
    $cfp = $this->getCurrentFullPath();
    foreach ($scf as $f) {
      if ($f['type'] == 'directory') {
        // ...
        continue;
      }
      Shell::trashFile($cfp . $f['name']);
    }
    $this->deselectAll();
    $this->refresh();
  }

  public function dosyalariKopyala()
  {
    $selected = $this->selectedFiles();
    $cfp = $this->getCurrentFullPath();

    foreach ($this->kopyalanacak_yeni_dosya_adlari as $key => $value) {
      if (empty($value)) {
        continue;
      }
      if ($selected[$key]['type'] == 'directory') {
        continue;
      } else {
        if (strpos($selected[$key]['name'], '.') > -1) {
          $ext = last(explode('.', $selected[$key]['name']));
          $value .= '.' . $ext;
        }

        if (file_exists($cfp . $value)) {
          $this->error($selected[$key]['name'] . ' ad değiştirme başarısız. Aynı isimle başka bir dosya mevcut!');
          continue;
        }
      }
      copy($cfp . $selected[$key]['name'], $cfp . $value);

      $errors = $this->getErrorBag()->getMessages();

      if (!empty($errors)) {
        // ??...
      }

      if (empty($errors)) {
        $this->kopyala_modal = false;
        $this->kopyalanacak_yeni_dosya_adlari = [];
        $this->deselectAll();
        $this->refresh();
      }
    }
  }

  public function dosyaYukle()
  {
    $cfp = $this->getCurrentFullPath();
    foreach ($this->yuklenecek_dosyalar as $file) {
      $tmpPath = $file->getRealPath(); // real temp path
      $targetPath = $cfp .  $file->getClientOriginalName();
      if (file_exists($targetPath)) {
        $this->error($file->getClientOriginalName() . ' adına sahip başka bir dosya aynı klasöre yüklü.');
        continue;
      }
      rename($tmpPath, $targetPath);
    }
    $this->reset('yuklenecek_dosyalar');
    $this->refresh();
  }

  public function updatedYuklenecekKlasorDosyalari($files)
  {
    if (is_array($files) && count($files) > 0) {
      $cfp = $this->getCurrentFullPath();

      foreach ($files as $file) {
        $tmpPath = $file->getRealPath(); // real temp path
        $targetPath = $cfp .  $file->getClientOriginalName();
        if (file_exists($targetPath)) {
          $this->error($file->getClientOriginalName() . ' adına sahip başka bir dosya aynı klasöre yüklü.');
          continue;
        }
        rename($tmpPath, $targetPath);
      }
      $this->reset('yuklenecek_klasor_dosyalari');
      $this->klasor_yukle_modal = false;
      $this->refresh();
    }
  }

  public function tasimaHedefKlasorSec(){
    $this->tasima_hedef_klasoru =  Dialog::new()
      ->title('Lütfen dosyaları taşımak istediğiniz, hedef klasör seçiniz')
      ->folders()
      ->open();
  }

  public function seciliDosyalariTasi(){
    
    $scf = $this->selectedFiles();
    if(count($scf) == 0){
      $this->error('Taşımak için herhangi bir dosya seçmemişsiniz!');
      return;
    }
    
    if(trim($this->tasima_hedef_klasoru) == ''){
      $this->error('Geçerli bir hedef klasör seçemmişsiniz');
      return;
    }
    

    $cfp = $this->getCurrentFullPath();
    $overlap = false;
    foreach ($scf as $f) {
      if($f['type'] == 'directory'){
        // Klasör taşıyacağız  
        if(is_dir($this->tasima_hedef_klasoru.DIRECTORY_SEPARATOR.$f['name'])){
            $overlap = true;
            continue;
        }
        File::copyDirectory($f['path'], $this->tasima_hedef_klasoru.DIRECTORY_SEPARATOR.$f['name']);
        File::deleteDirectory($f['path']);
      }else{
        // Dosya taşıyacağız..
        if(file_exists($this->tasima_hedef_klasoru.DIRECTORY_SEPARATOR.$f['name'])){
          $overlap = true;
          continue;
        }
        File::move($f['path'], $this->tasima_hedef_klasoru.DIRECTORY_SEPARATOR.$f['name']);
      }
    }

    if($overlap){
      $this->error('Bazı dosyalar taşınamadı. Lütfen kontrol edin');
    }
    $this->refresh();
    $this->tasima_modal = false;
    $this->deselectAll();

  }

  
}
