<?php
return static function ($route): ?string {
    if (!is_array($route)) { return null; }
    $duration = $route['duration_minutes'] ?? null;
    if (!is_numeric($duration)) { return null; }
    $minutes = max(0, (int) round((float) $duration));
    if ($minutes < 60) { return $minutes . ' мин'; }
    $hours = intdiv($minutes, 60);
    $remaining = $minutes % 60;
    return $hours . ' ч' . ($remaining > 0 ? ' ' . str_pad((string) $remaining, 2, '0', STR_PAD_LEFT) . ' мин' : '');
};
