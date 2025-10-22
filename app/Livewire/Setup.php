<?php

namespace App\Livewire;

use App\Models\StartingPath;
use Livewire\Component;
use Mary\Traits\Toast;
use Native\Desktop\Dialog;
class Setup extends Component
{
  
    use Toast;

    public $path = '';
    public $name = '';
    
    public function savePath()
    {
        $this->validate([
            'path' => 'required|string|max:500',
            'name' => 'required|string',
        ]);

        $varmi = StartingPath::where('path', $this->path)->first();
        
        if($varmi){
          $this->error('Bu klasör daha önce seçilmiş');
          return;
        }

        
        StartingPath::create(
            [
              'name' => $this->name,
              'path' => $this->path,
            ]
        );
        
        // Redirect to welcome page
        return $this->redirectRoute('welcome');
    }

    public function pickDirectory(){
      $this->path = Dialog::new()
        ->title('Lütfen bir klasör seçiniz')
        ->folders()
        ->open();
      
    }

    
    public function render()
    {
        return view('livewire.setup');
    }
}
