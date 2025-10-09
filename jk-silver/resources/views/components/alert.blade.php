@props(['type' => 'success', 'position' => 'right-4', 'dismissable' => true, 'id' => null])

@php
    $alertTypes = [
        'success' => ['class' => 'alert-success', 'icon' => 'check-circle'],
        'error' => ['class' => 'alert-danger', 'icon' => 'exclamation-circle'],
        'warning' => ['class' => 'alert-warning', 'icon' => 'exclamation-triangle'],
        'info' => ['class' => 'alert-info', 'icon' => 'info-circle'],
    ][$type] ?? ['class' => 'alert-info', 'icon' => 'info-circle'];
    
    $alertClass = $alertTypes['class'];
    $icon = $alertTypes['icon'];
    $alertId = $id ?? uniqid('alert-');
    
    // Convert position to Bootstrap classes
    $positionClass = 'fixed-top';
    $marginClass = 'mt-5';
    
    if (str_contains($position, 'right')) {
        $positionClass = 'fixed-top';
        $marginClass = 'mt-5 me-4';
    }
    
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
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-x-8"
         x-transition:enter-end="opacity-100 transform translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform translate-x-0"
         x-transition:leave-end="opacity-0 transform translate-x-8"
         class="alert {{ $alertClass }} alert-dismissible fade show {{ $positionClass }} {{ $marginClass }}" 
         style="max-width: 400px; 
                {{ str_contains($position, 'right') ? 'right: 20px; left: auto;' : 'left: 20px; right: auto;' }}
                padding: 1rem 1.5rem;
                display: flex; 
                align-items: center;
                gap: 1rem;
                z-index: 1050;"
         role="alert">
        <i class="fas fa-{{ $icon }} flex-shrink-0" style="font-size: 1.25rem;"></i>
        <div class="flex-grow-1">
            {!! $message !!}
        </div>
        @if($dismissable)
            <button type="button" 
                    class="close" 
                    @click="show = false"
                    aria-label="Close"
                    style="color: white; opacity: 1; font-size: 1.5rem; line-height: 1; padding: 0.5rem; margin-left: 1rem; background: none; border: none; cursor: pointer;">
                <span aria-hidden="true">&times;</span>
            </button>
        @endif
    </div>
@endif