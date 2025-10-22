<?php

namespace App\Livewire;

use App\Models\StartingPath;
use Livewire\Component;


class Welcome extends Component
{
    public $paths = [];
    public function mount()
    {
        // Check if we have any starting paths
        $this->paths = StartingPath::all();
        
        if (!$this->paths->empty()) {
            return $this->redirectRoute('setup');
        }
    }

    public function delete($id){
        StartingPath::destroy($id);
        $this->mount();
    }

    public function openFolder($id){
      return response()->redirectTo('folder/'.$id);
    }
    
    public function render()
    {
        return view('livewire.welcome');
    }
}
