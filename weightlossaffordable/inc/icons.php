<?php
/**
 * Inline SVG icon set (stroke icons, currentColor). Keeps templates dependency-free.
 *
 * @package WeightLossAffordable
 */

if (!defined('ABSPATH')) {
    exit;
}

function wla_icon(string $name, string $class = 'icon'): string
{
    $paths = [
        'arrow'       => '<path d="M4.5 12h15"/><path d="M13.5 6l6 6-6 6"/>',
        'arrow_up'    => '<path d="M7 17L17 7"/><path d="M8.5 7H17v8.5"/>',
        'search'      => '<circle cx="11" cy="11" r="6.5"/><path d="M16 16l4.5 4.5"/>',
        'heart'       => '<path d="M12 20s-7.5-4.6-7.5-9.7A4.3 4.3 0 0 1 12 7.4a4.3 4.3 0 0 1 7.5 2.9C19.5 15.4 12 20 12 20z"/>',
        'menu'        => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close'       => '<path d="M6 6l12 12M18 6L6 18"/>',
        'chevron'     => '<path d="M6 9l6 6 6-6"/>',
        'plus'        => '<path d="M12 5v14M5 12h14"/>',
        'check'       => '<path d="M4.5 12.5l5 5 10-11"/>',
        'check_circle'=> '<circle cx="12" cy="12" r="9.5"/><path d="M7.8 12.3l2.8 2.9 5.6-6"/>',
        'video'       => '<rect x="2.5" y="6" width="13" height="12" rx="3"/><path d="M15.5 11l6-3.5v9l-6-3.5z"/>',
        'truck'       => '<path d="M2.5 7.5h10v9h-10z"/><path d="M12.5 11h4l3 3v2.5h-7z"/><circle cx="6.5" cy="18" r="1.8"/><circle cx="16.5" cy="18" r="1.8"/>',
        'shield'      => '<path d="M12 3l7 3v5.5c0 4.3-2.9 8.2-7 9.5-4.1-1.3-7-5.2-7-9.5V6l7-3z"/><path d="M9 12l2 2 4-4"/>',
        'clock'       => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3.5 2"/>',
        'alert'       => '<path d="M12 4.5l8.5 15h-17z"/><path d="M12 10v4M12 17h.01"/>',
        'flask'       => '<path d="M9.5 3v6L4.5 18a2.5 2.5 0 0 0 2.2 3.5h10.6A2.5 2.5 0 0 0 19.5 18L14.5 9V3"/><path d="M8 3h8M7 14h10"/>',
        'spark'       => '<path d="M12 2.5l2.1 5.9 5.9 2.1-5.9 2.1L12 18.5l-2.1-5.9L4 10.5l5.9-2.1z"/>',
        'pin'         => '<path d="M12 21s6.5-6 6.5-10.5a6.5 6.5 0 1 0-13 0C5.5 15 12 21 12 21z"/><circle cx="12" cy="10.5" r="2.4"/>',
        'card'        => '<rect x="2.5" y="5.5" width="19" height="13" rx="3"/><path d="M2.5 10h19M6 14.5h3"/>',
        'chat'        => '<path d="M4 5.5h16v10H9l-5 4z"/><path d="M8 9.5h8M8 12.5h5"/>',
        'star'        => '<path d="M12 2.5l2.9 6.1 6.6.9-4.8 4.6 1.2 6.6L12 17.6 6.1 20.7l1.2-6.6L2.5 9.5l6.6-.9z"/>',
        'syringe'     => '<path d="M14 3l7 7"/><path d="M18.5 5.5l-9 9-4.5 1.5L6.5 11.5l9-9"/><path d="M4 20l2.5-2.5"/><path d="M11 8l5 5"/>',
        'pill'        => '<rect x="2.5" y="8.5" width="19" height="7" rx="3.5" transform="rotate(-40 12 12)"/><path d="M9 15l6-6"/>',
        'leaf'        => '<path d="M4 20c0-8 5-14 16-15 0 10-5 15-11 15-2.5 0-5 0-5 0z"/><path d="M9 15c2-3 5-5.5 8-7"/>',
        'calc'        => '<rect x="5" y="3" width="14" height="18" rx="3"/><path d="M8.5 8h7M8.5 12.5h1M12 12.5h1M15.5 12.5h.01M8.5 16h1M12 16h1M15.5 16h.01"/>',
        'clipboard'   => '<rect x="5" y="4.5" width="14" height="16" rx="3"/><path d="M9 4.5V3.8A1.8 1.8 0 0 1 10.8 2h2.4A1.8 1.8 0 0 1 15 3.8v.7"/><path d="M8.5 11h7M8.5 15h4.5"/>',
        'phone'       => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
        'mail'        => '<rect x="3" y="5.5" width="18" height="13" rx="3"/><path d="M4 7l8 6 8-6"/>',
        'refresh'     => '<path d="M20 11a8 8 0 1 0-2.3 5.7"/><path d="M20 4v7h-7"/>',
    ];
    $body = $paths[$name] ?? $paths['arrow'];
    return '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $body . '</svg>';
}
