<?php

namespace App\Helpers;

class DurationHelper
{
    /**
     * Formats duration in minutes into a human-readable string (e.g., "1 hr 30 mins").
     *
     * @param int|null $totalMinutes The total duration in minutes.
     * @return string
     */
    public static function formatMinutes(?int $totalMinutes): string
    {
        if ($totalMinutes === null || $totalMinutes < 0) {
            return 'N/A';
        }

        if ($totalMinutes === 0) {
            return '0 mins';
        }

        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;

        $parts = [];

        if ($hours > 0) {
            $parts[] = $hours . ($hours === 1 ? ' hr' : ' hrs');
        }

        if ($minutes > 0) {
            $parts[] = $minutes . ($minutes === 1 ? ' min' : ' mins');
        }

        if (empty($parts)) {
             // Should not happen if totalMinutes > 0, but as a fallback
             return $totalMinutes . ' mins';
        }


        return implode(' ', $parts);
    }
}