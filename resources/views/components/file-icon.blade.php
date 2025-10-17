@props(['type' => 'file', 'class' => 'w-6 h-6'])

@php
$iconClass = $attributes->get('class', 'w-6 h-6');
@endphp

@switch($type)
    @case('folder')
        <svg {{ $attributes->merge(['class' => $iconClass]) }} fill="currentColor" viewBox="0 0 24 24">
            <path d="M10 4H4c-1.11 0-2 .89-2 2v12c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2h-8l-2-2z"/>
        </svg>
        @break
        
    @case('pdf')
        <svg {{ $attributes->merge(['class' => $iconClass]) }} fill="currentColor" viewBox="0 0 24 24">
            <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
            <path d="M10.5,11.5C10.5,12.3 9.8,13 9,13H8V15H7V10H9A1.5,1.5 0 0,1 10.5,11.5M9,12C9.3,12 9.5,11.8 9.5,11.5C9.5,11.2 9.3,11 9,11H8V12H9M12,10H13V15H12V10M15,10H16.5A1.5,1.5 0 0,1 18,11.5V12.5A1.5,1.5 0 0,1 16.5,14H15V15H14V10H15M15,11V13H16.5V11H15Z"/>
        </svg>
        @break
        
    @case('word')
        <svg {{ $attributes->merge(['class' => $iconClass]) }} fill="currentColor" viewBox="0 0 24 24">
            <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
            <path d="M7,11H9L10,15L11,11H13L11.5,17H8.5L7,11Z"/>
        </svg>
        @break
        
    @case('excel')
        <svg {{ $attributes->merge(['class' => $iconClass]) }} fill="currentColor" viewBox="0 0 24 24">
            <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
            <path d="M8,11L10,14L8,17H9.5L10.75,15.25L12,17H13.5L11.5,14L13.5,11H12L10.75,12.75L9.5,11H8Z"/>
        </svg>
        @break
        
    @case('powerpoint')
        <svg {{ $attributes->merge(['class' => $iconClass]) }} fill="currentColor" viewBox="0 0 24 24">
            <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
            <path d="M7,11H9.5A1.5,1.5 0 0,1 11,12.5A1.5,1.5 0 0,1 9.5,14H8V17H7V11M8,12V13H9.5A0.5,0.5 0 0,0 10,12.5A0.5,0.5 0 0,0 9.5,12H8Z"/>
        </svg>
        @break
        
    @case('image')
        <svg {{ $attributes->merge(['class' => $iconClass]) }} fill="currentColor" viewBox="0 0 24 24">
            <path d="M8.5,13.5L11,16.5L14.5,12L19,18H5M21,19V5C21,3.89 20.1,3 19,3H5A2,2 0 0,0 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19Z"/>
        </svg>
        @break
        
    @case('video')
        <svg {{ $attributes->merge(['class' => $iconClass]) }} fill="currentColor" viewBox="0 0 24 24">
            <path d="M17,10.5V7A1,1 0 0,0 16,6H4A1,1 0 0,0 3,7V17A1,1 0 0,0 4,18H16A1,1 0 0,0 17,17V13.5L21,17.5V6.5L17,10.5Z"/>
        </svg>
        @break
        
    @case('audio')
        <svg {{ $attributes->merge(['class' => $iconClass]) }} fill="currentColor" viewBox="0 0 24 24">
            <path d="M14,3.23V5.29C16.89,6.15 19,8.83 19,12C19,15.17 16.89,17.84 14,18.7V20.77C18,19.86 21,16.28 21,12C21,7.72 18,4.14 14,3.23M16.5,12C16.5,10.23 15.5,8.71 14,7.97V16C15.5,15.29 16.5,13.76 16.5,12M3,9V15H7L12,20V4L7,9H3Z"/>
        </svg>
        @break
        
    @case('archive')
        <svg {{ $attributes->merge(['class' => $iconClass]) }} fill="currentColor" viewBox="0 0 24 24">
            <path d="M14,17H12V15H14M14,13H12V11H14M12,9H14V7H12M10,15H12V13H10M10,11H12V9H10M10,7H12V5H10M16,1H8A2,2 0 0,0 6,3V21A2,2 0 0,0 8,23H16A2,2 0 0,0 18,21V3A2,2 0 0,0 16,1Z"/>
        </svg>
        @break
        
    @case('code')
        <svg {{ $attributes->merge(['class' => $iconClass]) }} fill="currentColor" viewBox="0 0 24 24">
            <path d="M14.6,16.6L19.2,12L14.6,7.4L16,6L22,12L16,18L14.6,16.6M9.4,16.6L4.8,12L9.4,7.4L8,6L2,12L8,18L9.4,16.6Z"/>
        </svg>
        @break
        
    @case('text')
        <svg {{ $attributes->merge(['class' => $iconClass]) }} fill="currentColor" viewBox="0 0 24 24">
            <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
        </svg>
        @break
        
    @case('config')
        <svg {{ $attributes->merge(['class' => $iconClass]) }} fill="currentColor" viewBox="0 0 24 24">
            <path d="M12,15.5A3.5,3.5 0 0,1 8.5,12A3.5,3.5 0 0,1 12,8.5A3.5,3.5 0 0,1 15.5,12A3.5,3.5 0 0,1 12,15.5M19.43,12.97C19.47,12.65 19.5,12.33 19.5,12C19.5,11.67 19.47,11.34 19.43,11L21.54,9.37C21.73,9.22 21.78,8.95 21.66,8.73L19.66,5.27C19.54,5.05 19.27,4.96 19.05,5.05L16.56,6.05C16.04,5.66 15.5,5.32 14.87,5.07L14.5,2.42C14.46,2.18 14.25,2 14,2H10C9.75,2 9.54,2.18 9.5,2.42L9.13,5.07C8.5,5.32 7.96,5.66 7.44,6.05L4.95,5.05C4.73,4.96 4.46,5.05 4.34,5.27L2.34,8.73C2.22,8.95 2.27,9.22 2.46,9.37L4.57,11C4.53,11.34 4.5,11.67 4.5,12C4.5,12.33 4.53,12.65 4.57,12.97L2.46,14.63C2.27,14.78 2.22,15.05 2.34,15.27L4.34,18.73C4.46,18.95 4.73,19.03 4.95,18.95L7.44,17.94C7.96,18.34 8.5,18.68 9.13,18.93L9.5,21.58C9.54,21.82 9.75,22 10,22H14C14.25,22 14.46,21.82 14.5,21.58L14.87,18.93C15.5,18.68 16.04,18.34 16.56,17.94L19.05,18.95C19.27,19.03 19.54,18.95 19.66,18.73L21.66,15.27C21.78,15.05 21.73,14.78 21.54,14.63L19.43,12.97Z"/>
        </svg>
        @break
        
    @default
        <svg {{ $attributes->merge(['class' => $iconClass]) }} fill="currentColor" viewBox="0 0 24 24">
            <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
        </svg>
@endswitch