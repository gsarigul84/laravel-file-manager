@props([
    'label' => null,
    'help' => null,
    'error' => null,
    'required' => false,
    'type' => 'text'
])

<div {{ $attributes->only('class') }}>
    @if($label)
        <label for="{{ $attributes->get('id') }}" class="block text-sm font-medium text-gray-700 mb-2">
            {{ $label }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif
    
    <div class="relative">
        <input 
            type="{{ $type }}"
            {{ $attributes->except(['class', 'label', 'help', 'error', 'required'])->merge([
                'class' => 'block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm' . ($error ? ' border-red-300 focus:border-red-500 focus:ring-red-500' : '')
            ]) }}
        >
        {{ $slot }}
    </div>
    
    @if($error)
        <x-form-error :message="$error" />
    @endif
    
    @if($help)
        <p class="mt-2 text-sm text-gray-500">{{ $help }}</p>
    @endif
</div>