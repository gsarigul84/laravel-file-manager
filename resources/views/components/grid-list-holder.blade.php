@props([
  'f',
  'index'
])
@php
  $callMethod = 'openFile';
  if($f['type'] == 'directory'){
    $callMethod = 'openDirectory';
  }
@endphp
<x-list-item   :item="$f"
x-data="{
  clickTimeout: null,
  onClick() {
      clearTimeout(this.clickTimeout);
      this.clickTimeout = setTimeout(() => {
          $wire.select({{ $index }});
      }, 250);
  },
  open() {
      clearTimeout(this.clickTimeout);
          $wire.{{ $callMethod }}('{{ $f['path'] }}');
  }
}"
@click="onClick"
@dblclick="open"
value="name" 
title="{{ $f['path'] }}" 
@class([
  'hover:bg-base-200 cursor-pointer',
  'bg-red-50' => $f['selected']
]) >
  <x-slot:avatar>
    <div class="flex justify-between align-middle">
      <x-checkbox />
      <x-file-icon type="{{ $f['iconType'] }}" />
    </div>
  </x-slot:avatar>
  <x-slot:value>
    @if($f['iconType'] == 'folder')
    <div wire:dblclick="openDirectory('{{ $f['path'] }}')" class="w-full h-full cursor-pointer text-sm text-secondary">
      {{ $f['name'] }}
    </div>
    @endif
    
    @if($f['iconType'] != 'folder')
    <div wire:dblclick="openFile('{{ $f['path'] }}')" class="w-full h-full cursor-pointer text-sm text-secondary">
      {{ $f['name'] }}
    </div>
    @endif
  </x-slot:value>
  <x-slot:sub-value>
    <div class="text-xs">Son güncelleme: {{ date('d.m.Y H:i', strtotime($f['modified'])) }}</div>
    @if($f['iconType'] != 'folder')
      <div class="text-xs">Boyut: {{ Number::fileSize($f['size']) }}</div>
    @endif
  </x-slot:sub-value>
</x-list-item>