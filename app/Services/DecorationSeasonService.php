<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use DateTimeInterface;

class DecorationSeasonService
{
    public function activeKeys(?DateTimeInterface $instant = null): array
    {
        $timezone = (string) config('decoration_seasons.timezone', 'America/Bogota');
        $now = ($instant
            ? CarbonImmutable::instance($instant)
            : CarbonImmutable::now())->setTimezone($timezone);
        $today = ((int) $now->format('n') * 100) + (int) $now->format('j');

        $active = [];

        foreach (config('decoration_seasons.seasons', []) as $key => $season) {
            $start = ((int) $season['start']['month'] * 100) + (int) $season['start']['day'];
            $end = ((int) $season['end']['month'] * 100) + (int) $season['end']['day'];
            $isActive = $start <= $end
                ? $today >= $start && $today <= $end
                : $today >= $start || $today <= $end;

            if ($isActive) {
                $active[] = $key;
            }
        }

        return $active;
    }

    public function seasonalKinds(): array
    {
        $kinds = [];

        foreach (config('decoration_seasons.seasons', []) as $season) {
            $kinds = array_merge($kinds, $season['kinds'] ?? []);
        }

        return array_values(array_unique($kinds));
    }

    public function inactiveSeasonalKinds(?DateTimeInterface $instant = null): array
    {
        return array_values(array_filter(
            $this->seasonalKinds(),
            fn (string $kind) => ! $this->isAvailable($kind, $instant)
        ));
    }

    public function isAvailable(string $kind, ?DateTimeInterface $instant = null): bool
    {
        $seasonKeys = [];

        foreach (config('decoration_seasons.seasons', []) as $key => $season) {
            if (in_array($kind, $season['kinds'] ?? [], true)) {
                $seasonKeys[] = $key;
            }
        }

        if ($seasonKeys === []) {
            return true;
        }

        return count(array_intersect($seasonKeys, $this->activeKeys($instant))) > 0;
    }

    public function secondsUntilNextChange(?DateTimeInterface $instant = null): int
    {
        $timezone = (string) config('decoration_seasons.timezone', 'America/Bogota');
        $now = ($instant
            ? CarbonImmutable::instance($instant)
            : CarbonImmutable::now())->setTimezone($timezone);
        $candidates = [];

        foreach (config('decoration_seasons.seasons', []) as $season) {
            foreach ([$season['start'], $season['end']] as $index => $boundary) {
                $year = (int) $now->format('Y');
                $date = CarbonImmutable::create(
                    $year,
                    (int) $boundary['month'],
                    (int) $boundary['day'],
                    0,
                    0,
                    0,
                    $timezone
                );

                if ($index === 1) {
                    $date = $date->addDay();
                }

                if ($date->lessThanOrEqualTo($now)) {
                    $date = CarbonImmutable::create(
                        $year + 1,
                        (int) $boundary['month'],
                        (int) $boundary['day'],
                        0,
                        0,
                        0,
                        $timezone
                    );

                    if ($index === 1) {
                        $date = $date->addDay();
                    }
                }

                $candidates[] = $date;
            }
        }

        $next = collect($candidates)->sortBy(fn (CarbonImmutable $date) => $date->getTimestamp())->first();

        return max(1, $next->getTimestamp() - $now->getTimestamp());
    }
}
