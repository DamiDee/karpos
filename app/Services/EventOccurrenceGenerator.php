<?php

namespace App\Services;

use App\Models\Event;
use Carbon\Carbon;
use Carbon\CarbonPeriod;


class EventOccurrenceGenerator
{
    /**
     * Generates occurrences for a recurring event within a given date range.
     *
     * @param Event $event The recurring event model.
     * @param Carbon $startDate The start date/time for generating occurrences.
     * @param Carbon $endDate The end date/time for generating occurrences.
     * @return array<Carbon> An array of Carbon instances representing the occurrence start dates/times.
     */
    public function generateOccurrences(Event $event, Carbon $startDate, Carbon $endDate): array
    {
        $occurrences = [];

        if ($event->recurrence_type === 'none') {
            if ($event->start_date->between($startDate, $endDate)) {
                 return [$event->start_date];
            }
            return [];
        }

        $iterationStartDate = $event->start_date > $startDate ? $event->start_date : $startDate;
        $iterationEndDate = $endDate;

         if ($event->recurrence_until !== null) {
              $recurrenceUntilDateTime = Carbon::parse($event->recurrence_until)->endOfDay();
              if ($recurrenceUntilDateTime < $iterationEndDate) {
                  $iterationEndDate = $recurrenceUntilDateTime;
              }
         }

         if ($iterationStartDate > $iterationEndDate) {
             return [];
         }

        $interval = max(1, $event->recurrence_interval ?? 1); // Ensure interval is at least 1


        // Use CarbonPeriod for easier iteration - REMOVE THE ->interval() CALL HERE
        $period = CarbonPeriod::since($event->start_date)
                             ->until($iterationEndDate);
                             // REMOVED ->interval((int) $interval); // Apply the interval


        switch ($event->recurrence_type) {
            case 'daily':
                // Call the unit method on the period object with the interval
                $period->days($interval); // Repeat every X days
                break;
            case 'weekly':
                 // Call the unit method on the period object with the interval
                $period->weeks($interval); // Repeat every X weeks
                 if (!empty($event->recurrence_days) && is_array($event->recurrence_days)) {
                     // Filter occurrences to include only the specified days of the week
                     $period->filter(function ($date) use ($event) {
                          return in_array($date->dayOfWeek, $event->recurrence_days);
                     });
                 } else {
                     // If weekly but no days specified, repeat every X weeks on the start_date's day of week
                      $period->days($interval * 7); // Simple workaround
                 }
                break;
            case 'monthly':
                 // Call the unit method on the period object with the interval
                 $period->months($interval); // Repeat every X months
                 // TODO: Implement more complex monthly rule logic
                 $period->filter(function ($date) use ($event) {
                     return $date->day === $event->start_date->day;
                 });

                break;
            case 'yearly':
                 // Call the unit method on the period object with the interval
                $period->years($interval); // Repeat every X years
                 // TODO: Implement more complex yearly logic
                 $period->filter(function ($date) use ($event) {
                      return $date->month === $event->start_date->month && $date->day === $event->start_date->day;
                 });
                break;
        }

        // Collect occurrences that fall within the requested generation range
        // We iterate from the event's start_date but only collect if within the requested range
        foreach ($period as $date) {
            if ($date >= $iterationStartDate && $date <= $iterationEndDate) {
                $occurrences[] = $date->copy();
            }
        }

         // Sort occurrences chronologically
         usort($occurrences, function ($a, $b) {
             return $a <=> $b;
         });


        return $occurrences;
    }
}