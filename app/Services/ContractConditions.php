<?php

namespace App\Services;

use App\Models\Setting;

/**
 * The conditions nearly every contract has: notice period, statement date,
 * end of the statement period, payout threshold and place of jurisdiction.
 *
 * They are Vertragswerte like any other (stored in placeholder_values and
 * printed for {notice_period} …), but have a field of their own in the form
 * and a standard kept in the settings; a template may set its own.
 *
 * A value picked in the form is stored without a language and written out in
 * the contract's language when shown:
 *
 *   P3W               «drei Wochen» | «three weeks»   (D, W or M)
 *   --12-15           «15. Dezember»
 *   --12-31/prev      «31. Dezember des Vorjahres»
 *   CHF:100           «CHF 100»
 *
 * Anything else is the user's own wording and printed as typed.
 */
class ContractConditions
{
    public const SETTING = 'contracts.condition_defaults';

    public const FIELDS = [
        'notice_period' => ['label' => 'Kündigungsfrist', 'type' => 'duration', 'default' => 'P3W'],
        'billing_date' => ['label' => 'Abrechnungsdatum', 'type' => 'monthday', 'default' => '--12-15'],
        'billing_period_end' => ['label' => 'Abrechnungsperiode bis', 'type' => 'monthday', 'default' => '--12-31'],
        'payout_threshold' => ['label' => 'Auszahlung ab', 'type' => 'money', 'default' => 'CHF:100'],
        'jurisdiction' => ['label' => 'Gerichtsstand', 'type' => 'text', 'default' => 'Winterthur'],
    ];

    private const DURATION = '/^P([1-9]\d{0,2})([DWM])$/';
    private const MONTH_DAY = '#^--(\d{2})-(\d{2})(/prev)?$#';
    private const MONEY = '/^CHF:(\d{1,9}(?:\.\d{1,2})?)$/';

    private const NUMBERS = [
        'de' => [2 => 'zwei', 'drei', 'vier', 'fünf', 'sechs', 'sieben', 'acht', 'neun', 'zehn', 'elf', 'zwölf'],
        'en' => [2 => 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve'],
        'fr' => [2 => 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf', 'dix', 'onze', 'douze'],
        'es' => [2 => 'dos', 'tres', 'cuatro', 'cinco', 'seis', 'siete', 'ocho', 'nueve', 'diez', 'once', 'doce'],
    ];

    /** One of a unit, written out, and the plural noun */
    private const UNITS = [
        'de' => ['D' => ['einen Tag', 'Tage'], 'W' => ['eine Woche', 'Wochen'], 'M' => ['einen Monat', 'Monate']],
        'en' => ['D' => ['one day', 'days'], 'W' => ['one week', 'weeks'], 'M' => ['one month', 'months']],
        'fr' => ['D' => ['un jour', 'jours'], 'W' => ['une semaine', 'semaines'], 'M' => ['un mois', 'mois']],
        'es' => ['D' => ['un día', 'días'], 'W' => ['una semana', 'semanas'], 'M' => ['un mes', 'meses']],
    ];

    /** German after «von», «mit» …: «von drei Monaten» */
    private const UNITS_DATIVE = ['D' => ['einem Tag', 'Tagen'], 'W' => ['einer Woche', 'Wochen'], 'M' => ['einem Monat', 'Monaten']];

    private const MONTHS = [
        'de' => [1 => 'Januar', 'Februar', 'März', 'April', 'Mai', 'Juni', 'Juli', 'August', 'September', 'Oktober', 'November', 'Dezember'],
        'en' => [1 => 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
        'fr' => [1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'],
        'es' => [1 => 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'],
    ];

    private const PREVIOUS_YEAR = [
        'de' => 'des Vorjahres',
        'en' => 'of the previous year',
        'fr' => "de l'année précédente",
        'es' => 'del año anterior',
    ];

    public static function isCondition(string $key): bool
    {
        return isset(self::FIELDS[$key]);
    }

    /**
     * The standard of every condition, as stored.
     *
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        $stored = Setting::get(self::SETTING, []);
        $defaults = [];
        foreach (self::FIELDS as $key => $field) {
            $defaults[$key] = is_array($stored) && array_key_exists($key, $stored)
                ? (string) $stored[$key]
                : $field['default'];
        }

        return $defaults;
    }

    /**
     * @param array<int, array{key: string, value: string}> $rows cleaned rows
     */
    public static function setDefaults(array $rows): void
    {
        $values = array_column($rows, 'value', 'key');
        Setting::set(self::SETTING, array_intersect_key($values, self::FIELDS) + self::defaults());
    }

    /**
     * A stored value as the contract prints it.
     */
    public static function format(string $key, string $value, string $language = 'de', bool $dative = false): string
    {
        $language = isset(self::MONTHS[$language]) ? $language : 'de';

        return match (self::FIELDS[$key]['type'] ?? null) {
            'duration' => self::duration($value, $language, $dative),
            'monthday' => self::monthDay($value, $language),
            'money' => preg_match(self::MONEY, $value) ? 'CHF ' . self::amount($value) : $value,
            default => $value,
        };
    }

    /**
     * «100» of «CHF:100», for a text that writes the currency itself; null
     * for the user's own wording.
     */
    public static function amount(string $value): ?string
    {
        if (!preg_match(self::MONEY, $value, $m)) {
            return null;
        }
        $amount = (float) $m[1];

        return number_format($amount, fmod($amount, 1.0) === 0.0 ? 0 : 2, '.', "'");
    }

    /** False for a date that does not exist, such as the 31st of February. */
    public static function isValid(string $key, string $value): bool
    {
        if ((self::FIELDS[$key]['type'] ?? null) !== 'monthday' || !preg_match(self::MONTH_DAY, $value, $m)) {
            return true;
        }

        return checkdate((int) $m[1], (int) $m[2], 2024);
    }

    private static function duration(string $value, string $language, bool $dative): string
    {
        if (!preg_match(self::DURATION, $value, $m)) {
            return $value;
        }
        $count = (int) $m[1];
        [$one, $many] = $language === 'de' && $dative ? self::UNITS_DATIVE[$m[2]] : self::UNITS[$language][$m[2]];

        return $count === 1 ? $one : (self::NUMBERS[$language][$count] ?? $count) . ' ' . $many;
    }

    private static function monthDay(string $value, string $language): string
    {
        if (!preg_match(self::MONTH_DAY, $value, $m) || !checkdate((int) $m[1], (int) $m[2], 2024)) {
            return $value;
        }
        $day = (int) $m[2];
        $month = self::MONTHS[$language][(int) $m[1]];

        $date = match ($language) {
            'en' => "{$day} {$month}",
            'fr' => ($day === 1 ? '1er' : $day) . " {$month}",
            'es' => "{$day} de {$month}",
            default => "{$day}. {$month}",
        };

        return isset($m[3]) ? $date . ' ' . self::PREVIOUS_YEAR[$language] : $date;
    }
}
