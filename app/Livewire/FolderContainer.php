<?php

namespace App\Livewire;

use App\Models\StartingPath;
use Livewire\Component;

class FolderContainer extends Component
{
    public $id = 0;
    public $paths = [];
    public $tabs = [];
    public $selectedTab = '';
    public $firstTabName = '';
    public function mount(){
      if(intval($this->id) == 0){
        return response()->redirectTo('welcome');
      }
      $f = StartingPath::find($this->id);
      if(!$f){
        return response()->redirectTo('welcome');
      }
      $this->paths = StartingPath::all();

      $ft = uniqid('tab_');
      $this->tabs[] = [
        'path' => $f,
        'id' => $ft
      ];
      $this->selectedTab = $ft;
    }

    public function openPath(StartingPath $path){
      $this->tabs[] = [
        'path' => $path,
        'id' => uniqid('tab_'),
      ];
    }


    public function render()
    {
        return view('livewire.folder-container');
    }
}
