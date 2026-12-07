<?php
if (!defined('APP_ACCESS')) { http_response_code(403); exit('Access denied'); }
function ui_icon(string $name): string {
    $icons = [
        'home' => '<path d="m3 10 9-7 9 7v10H3z"/><path d="M9 20v-7h6v7"/>',
        'users' => '<circle cx="9" cy="8" r="3"/><path d="M2 20v-2a7 7 0 0 1 14 0v2M17 5a3 3 0 0 1 0 6m2 3a5 5 0 0 1 3 5"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'shield' => '<path d="m12 3 8 3v6c0 5-8 9-8 9s-8-4-8-9V6z"/><path d="m9 12 2 2 4-4"/>',
        'provider' => '<path d="M5 3v6a5 5 0 0 0 10 0V3M3 3h4m6 0h4M10 14v2a5 5 0 0 0 10 0v-2"/><circle cx="20" cy="11" r="3"/>',
        'staff' => '<rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V4h8v3M3 13h18"/>',
        'logout' => '<path d="M10 3H4v18h6m4-14 5 5-5 5m-5-5h10"/>',
        'eye' => '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
        'edit' => '<path d="m15 5 4 4M4 20l5-1L21 7l-4-4L5 15z"/>',
        'trash' => '<path d="M3 6h18M9 6V3h6v3M6 6l1 15h10l1-15M10 10v7m4-7v7"/>',
        'tooth' => '<path d="M12 5c-3-3-9-2-9 4 0 4 3 6 4 11 1 3 3 0 3-4 0-3 4-3 4 0 0 4 2 7 3 4 1-5 4-7 4-11 0-6-6-7-9-4Z"/>',
        'list' => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2h6v2M9 10h6m-6 4h6m-6 4h4"/>',
    ];
    return '<svg class="ui-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'.($icons[$name] ?? '').'</svg>';
}
