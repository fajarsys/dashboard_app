@props(['type' => 'success'])

@php
$colors = [
    'success' => ['bg' => 'rgba(46,160,67,0.1)', 'border' => 'rgba(46,160,67,0.3)', 'text' => '#3fb950', 'icon' => '✓'],
    'error'   => ['bg' => 'rgba(248,81,73,0.1)',  'border' => 'rgba(248,81,73,0.3)',  'text' => '#f85149', 'icon' => '✕'],
];
$c = $colors[$type] ?? $colors['success'];
@endphp

<div style="background: {{ $c['bg'] }}; border: 1px solid {{ $c['border'] }}; color: {{ $c['text'] }}; padding: 0.875rem 1.25rem; border-radius: 8px; margin-bottom: 1.25rem; font-size: 0.875rem; display: flex; align-items: center; gap: 0.625rem;">
    <span style="font-weight: 700;">{{ $c['icon'] }}</span>
    {{ $slot }}
</div>
