@props(['field' => null, 'message' => null])

<div 
    x-show="{{ $field ? "errors.{$field}" : 'message' }}" 
    x-transition 
    {{ $attributes->merge(['class' => 'mt-2 text-sm text-red-600']) }}
>
    <div class="flex items-center">
        <svg class="w-4 h-4 mr-1 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span x-text="{{ $field ? "errors.{$field}" : "'{$message}'" }}">{{ $message }}</span>
    </div>
</div>