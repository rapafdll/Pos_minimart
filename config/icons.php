<?php
/**
 * Shared SVG logo and icon helpers tailored for Minimart POS.
 */

function minimartLogo($size = 34) {
    $s = (int) $size;
    return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">'
        . '<rect width="40" height="40" rx="10" fill="url(#minimartLogoGrad)"/>'
        . '<path d="M9 15.5L11.2 10H28.8L31 15.5" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
        . '<path d="M9 15.5C9 17.4 10.6 19 12.6 19C14.5 19 16 17.5 16.3 15.6C16.6 17.5 18.1 19 20 19C21.9 19 23.4 17.5 23.7 15.6C24 17.5 25.5 19 27.4 19C29.4 19 31 17.4 31 15.5" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
        . '<path d="M11.5 19V29.5H28.5V19" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
        . '<path d="M17.5 29.5V23.5H22.5V29.5" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>'
        . '<defs><linearGradient id="minimartLogoGrad" x1="0" y1="0" x2="40" y2="40" gradientUnits="userSpaceOnUse">'
        . '<stop stop-color="#38BDF8"/><stop offset="1" stop-color="#2563EB"/>'
        . '</linearGradient></defs>'
        . '</svg>';
}

function minimartIcon($name, $size = 18) {
    $s = (int) $size;
    $icons = [
        'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'cart' => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2.5 3.5H5.5L7.6 14.5C7.8 15.4 8.6 16 9.5 16H18.2C19.1 16 19.9 15.4 20.1 14.5L21.5 7.5H6.3"/>',
        'sales_report' => '<path d="M3 3V19C3 20.1 3.9 21 5 21H21"/><path d="M7 15L11.5 10.5L15 13.5L20 7.5"/><path d="M16.5 7.5H20V11"/>',
        'goods' => '<path d="M5 10H19L17.6 19H6.4L5 10Z"/><path d="M8.5 10L11 5"/><path d="M15.5 10L13 5"/><path d="M3.5 10H20.5"/><path d="M10 14V16"/><path d="M14 14V16"/>',
        'purchase' => '<path d="M21 8.5L12 3.5L3 8.5V15.5L12 20.5L21 15.5V8.5Z"/><path d="M3 8.5L12 13.5L21 8.5"/><path d="M12 13.5V20.5"/><path d="M7.5 6L16.5 11"/>',
        'purchase_report' => '<path d="M3 3V19C3 20.1 3.9 21 5 21H21"/><rect x="7" y="12" width="3" height="6" rx="0.5"/><rect x="12" y="8" width="3" height="10" rx="0.5"/><rect x="17" y="10" width="3" height="8" rx="0.5"/>',
        'stock' => '<path d="M9 4H15"/><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 10H15"/><path d="M9 14H15"/><path d="M9 18H12"/>',
        'category' => '<path d="M20.59 13.41L13.42 20.58C12.64 21.36 11.37 21.36 10.59 20.58L3 13V4H12L19.59 11.59C20.37 12.37 21.37 12.63 20.59 13.41Z"/><circle cx="7.5" cy="8.5" r="1.2" fill="currentColor"/>',
        'vendor' => '<path d="M1 4H15V16H1V4Z"/><path d="M15 8H19.5L23 11.5V16H15V8Z"/><circle cx="5.5" cy="18" r="2"/><circle cx="18.5" cy="18" r="2"/>',
        'customer' => '<circle cx="12" cy="8" r="4"/><path d="M5 20C5 16.7 8.1 14 12 14C15.9 14 19 16.7 19 20"/>',
        'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 19.5C2.5 16.5 5.4 14.5 9 14.5C12.6 14.5 15.5 16.5 15.5 19.5"/><circle cx="17" cy="9" r="2.5"/><path d="M17 14.5C19.5 14.8 21.5 16.5 21.5 19.5"/>',
        'settings' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15A1.65 1.65 0 0 0 19.73 16.82L19.79 16.88A2 2 0 1 1 16.96 19.71L16.9 19.65A1.65 1.65 0 0 0 15.08 19.32A1.65 1.65 0 0 0 14.08 20.83V21A2 2 0 1 1 10.08 21V20.91A1.65 1.65 0 0 0 9 19.4A1.65 1.65 0 0 0 7.18 19.73L7.12 19.79A2 2 0 1 1 4.29 16.96L4.35 16.9A1.65 1.65 0 0 0 4.68 15.08A1.65 1.65 0 0 0 3.17 14.08H3A2 2 0 1 1 3 10.08H3.09A1.65 1.65 0 0 0 4.6 9A1.65 1.65 0 0 0 4.27 7.18L4.21 7.12A2 2 0 1 1 7.04 4.29L7.1 4.35A1.65 1.65 0 0 0 8.92 4.68H9A1.65 1.65 0 0 0 10 3.17V3A2 2 0 1 1 14 3V3.09A1.65 1.65 0 0 0 15 4.6A1.65 1.65 0 0 0 16.82 4.27L16.88 4.21A2 2 0 1 1 19.71 7.04L19.65 7.1A1.65 1.65 0 0 0 19.32 8.92V9A1.65 1.65 0 0 0 20.83 10H21A2 2 0 1 1 21 14H20.91A1.65 1.65 0 0 0 19.4 15Z"/>',
        'logout' => '<path d="M9 21H5C3.9 21 3 20.1 3 19V5C3 3.9 3.9 3 5 3H9"/><path d="M16 17L21 12L16 7"/><path d="M21 12H9"/>',
        'money' => '<rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12H6.01"/><path d="M18 12H18.01"/>',
        'receipt' => '<path d="M6 2H18V22L15 20L12 22L9 20L6 22V2Z"/><path d="M9.5 8H14.5"/><path d="M9.5 12H14.5"/><path d="M9.5 16H12.5"/>',
        'alert' => '<path d="M10.29 3.86L1.82 18A2 2 0 0 0 3.53 21H20.47A2 2 0 0 0 22.18 18L13.71 3.86A2 2 0 0 0 10.29 3.86Z"/><path d="M12 9V13"/><circle cx="12" cy="17" r="0.8" fill="currentColor"/>',
        'discount' => '<circle cx="9" cy="9" r="1.5"/><circle cx="15" cy="15" r="1.5"/><path d="M16 8L8 16"/><circle cx="12" cy="12" r="9"/>',
        'check' => '<circle cx="12" cy="12" r="9"/><path d="M8.5 12.5L10.8 14.8L15.5 9.8"/>',
        'payment' => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10H22"/><path d="M6 15H10"/>',
        'trash' => '<path d="M3 6H21"/><path d="M8 6V4H16V6"/><path d="M6 6L7 20H17L18 6"/><path d="M10 10V16"/><path d="M14 10V16"/>',
    ];

    $path = $icons[$name] ?? $icons['goods'];
    return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $path . '</svg>';
}
