@props(['type' => 'success', 'position' => 'right', 'dismissable' => true, 'id' => null])

@php
    $alertTypes = [
        'success' => [
            'class' => 'alert-success', 
            'icon' => 'check-circle',
            'gradient' => 'linear-gradient(135deg, #01ffd5 0%, #00b3ff 100%)',
            'text_color' => '#000000'
        ],
        'error' => [
            'class' => 'alert-danger', 
            'icon' => 'exclamation-circle',
            'gradient' => 'linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%)',
            'text_color' => '#ffffff'
        ],
        'warning' => [
            'class' => 'alert-warning', 
            'icon' => 'exclamation-triangle',
            'gradient' => 'linear-gradient(135deg, #f6d365 0%, #fda085 100%)',
            'text_color' => '#000000'
        ],
        'info' => [
            'class' => 'alert-info', 
            'icon' => 'info-circle',
            'gradient' => 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
            'text_color' => '#000000'
        ],
    ][$type] ?? [
        'class' => 'alert-info', 
        'icon' => 'info-circle',
        'gradient' => 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
        'text_color' => '#000000'
    ];
    
    $alertClass = $alertTypes['class'];
    $icon = $alertTypes['icon'];
    $alertId = $id ?? uniqid('alert-');
    
    // Get the message from the session
    $message = session($type);
    
    // Clear the session after getting the message to prevent showing it again
    if (session()->has($type)) {
        session()->forget($type);
    }
    
    // Check if it's an array of messages (like validation errors)
    if (is_array($message)) {
        $message = '<ul class="mb-0">' . implode('', array_map(function($msg) {
            return '<li>' . e($msg) . '</li>';
        }, (array)$message)) . '</ul>';
    }
@endphp

@if ($message)
    <div id="{{ $alertId }}"
         x-data="{ show: true }"
         x-show="show"
         x-init="
            // Auto-close after 5 seconds
            setTimeout(() => { show = false }, 5000);
            // Remove from DOM after animation completes
            $watch('show', value => { 
                if (!value) { 
                    setTimeout(() => { 
                        const el = document.getElementById('{{ $alertId }}');
                        if (el) el.remove();
                    }, 200);
                } 
            });
         "
         x-transition:enter-start="opacity-0 transform translate-x-8"
         x-transition:enter-end="opacity-100 transform translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform translate-x-0"
         x-transition:leave-end="opacity-0 transform translate-x-8"
         class="alert alert-dismissible fade show" 
         style="position: fixed;
                top: 70px;  /* Increased from 20px to 70px */
                {{ str_contains($position, 'right') ? 'right: 20px; left: auto;' : 'left: 20px; right: auto;' }}
                max-width: 400px;
                padding: 1rem 2.5rem 1rem 1.25rem;
                display: flex; 
                align-items: flex-start;
                gap: 0.75rem;
                z-index: 9999;
                background: {{ $alertTypes['gradient'] }} !important;
                color: {{ $alertTypes['text_color'] }} !important;
                border: none;
                border-radius: 8px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
                word-wrap: break-word;
                overflow-wrap: break-word;
                line-height: 1.5;"
         role="alert">
        <i class="fas fa-{{ $icon }} flex-shrink-0 mt-1" style="font-size: 1.25rem;"></i>
        <div class="flex-grow-1" style="overflow: hidden; padding-right: 1.5rem;">
            {!! $message !!}
        </div>
        @if($dismissable)
            <button type="button" 
                    class="close position-absolute" 
                    @click="show = false"
                    aria-label="Close"
                    style="position: absolute;
                    right: 0.5rem;
                    top: 0.5rem;
                    color: {{ $alertTypes['text_color'] }};
                    opacity: 0.8;
                    border: none;
                    background: transparent;
                    font-size: 1.5rem;
                    line-height: 1;
                    cursor: pointer;
                    padding: 0.25rem;
                    margin: -0.25rem -0.25rem -0.25rem 0.5rem;">
                <span aria-hidden="true">&times;</span>
            </button>
        @endif
    </div>
    
    <style>
        @media (max-width: 767.98px) {
            #{{ $alertId }} {
                left: 10px !important;
                right: 10px !important;
                max-width: calc(100% - 20px) !important;
                margin: 10px !important;
                padding: 0.75rem 2.5rem 0.75rem 1rem !important;
                top: 70px !important;  /* Increased from 20px to 70px */
                align-items: center !important;
            }
            #{{ $alertId }} .close {
                right: 0.5rem !important;
                top: 50% !important;
                transform: translateY(-50%);
                margin: 0 !important;
                padding: 0.25rem !important;
            }
            #{{ $alertId }} .flex-grow-1 {
                padding-right: 1.5rem !important;
            }
        }
    </style>
@endif