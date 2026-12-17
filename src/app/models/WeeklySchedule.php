<?php

final class WeeklySchedule
{
    public const WEEKS_AHEAD = 3;
    public const DAYS = ['Chúa Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
    public const TIMES = [
        'liturgy' => ['days' => [1, 2, 3, 4, 5], 'time' => '17:30', 'title' => 'Thánh lễ chiều'],
        'rehearsal' => ['days' => [4, 6], 'time' => '19:30', 'title' => 'Tập hát'],
    ];

    public static function label(string $kind): string
    {
        $days = self::TIMES[$kind]['days'];
        $names = array_map(fn($day) => self::DAYS[$day], $days);
        return count($names) === 2 ? implode(' và ', $names) : $names[0] . ' đến ' . end($names);
    }

    public static function summary(string $kind): string
    {
        return self::label($kind) . ' lúc ' . self::TIMES[$kind]['time'];
    }

    public static function monday(string $date): DateTimeImmutable
    {
        $zone = new DateTimeZone('Asia/Ho_Chi_Minh');
        $day = preg_match('/^[1-9]\d{3}-\d{2}-\d{2}$/D', $date)
            ? DateTimeImmutable::createFromFormat('!Y-m-d', $date, $zone) : false;
        if (!$day || $day->format('Y-m-d') !== $date) {
            $day = new DateTimeImmutable('today', $zone);
        }
        return $day->modify('monday this week');
    }

    /** Project the next seven days or the remaining dates in a selected month. */
    public static function upcoming(string $month, string $kind): array
    {
        $zone = new DateTimeZone('Asia/Ho_Chi_Minh');
        $now = new DateTimeImmutable('now', $zone);
        $start = $month ? new DateTimeImmutable($month . '-01', $zone) : $now;
        $end = $start->modify($month ? '+1 month' : '+7 days');
        $result = [];
        for ($week = self::monday($start->format('Y-m-d')); $week < $end; $week = $week->modify('+7 days')) {
            foreach (self::slots($week) as $key => $slot) {
                $date = new DateTimeImmutable($slot['starts_at']);
                if ($date < $now || $date < $start || $date >= $end) continue;
                if ($kind && $slot['kind'] !== $kind) continue;
                $result[] = $slot;
            }
        }
        return $result;
    }

    /** Include all of today so a late start still permits attendance after Mass. */
    public static function automaticSlots(DateTimeImmutable $now): array
    {
        $today = $now->setTimezone(new DateTimeZone('Asia/Ho_Chi_Minh'))->setTime(0, 0);
        $monday = self::monday($today->format('Y-m-d'));
        $slots = [];
        for ($i = 0; $i <= self::WEEKS_AHEAD; $i++) {
            foreach (self::slots($monday->modify("+$i weeks")) as $slot) {
                if (new DateTimeImmutable($slot['starts_at']) >= $today) $slots[] = $slot;
            }
        }
        return $slots;
    }

    /** UUIDv5 in the DNS namespace. A moved event still occupies its original slot. */
    private static function slotId(string $key): string
    {
        $namespace = hex2bin('6ba7b8109dad11d180b400c04fd430c8');
        $bytes = sha1($namespace . $key . '.weekly.angelchoir.onrender.com', true);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x50);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex(substr($bytes, 0, 16)), 4));
    }

    public static function slots(DateTimeImmutable $monday): array
    {
        $slots = [];
        for ($offset = 0; $offset < 7; $offset++) {
            $day = $monday->modify("+$offset days");
            $weekday = (int)$day->format('w');
            foreach (self::TIMES as $kind => $rule) {
                if (!in_array($weekday, $rule['days'], true)) continue;
                $start = $day->modify($rule['time']);
                // A service mislabelled as rehearsal at 17:30 must not cancel the 19:30 practice.
                $other = self::TIMES[$kind === 'liturgy' ? 'rehearsal' : 'liturgy'];
                $otherStart = in_array($weekday, $other['days'], true) ? $day->modify($other['time']) : null;
                $key = $kind . '-' . $day->format('Y-m-d');
                $slots[$key] = [
                    'id' => self::slotId($key),
                    'kind' => $kind,
                    'title' => $rule['title'] . ' ' . self::DAYS[$weekday],
                    'starts_at' => $start->format('c'),
                    'other_start' => $otherStart?->format('c'),
                    'location' => 'Nhà thờ Bắc Hòa',
                ];
            }
        }
        return $slots;
    }
}
