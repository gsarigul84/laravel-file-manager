<div class="h-full flex-1" x-data="{
    basliklar: {},
    init(){
      var vm = this;
      $wire.on('update-tab-title', (evt) => {
        vm.basliklar['tab_' + evt.folder.id] = evt.folder.title;
      })
    },
  }">
  
</div>