<?php

namespace App\Support;

class Initials
{
    /**
     * Build up to two initials from a person's name, skipping titles such as
     * "Dr." or "Ms." so a monogram never reads "DM" for "Dr. Musa".
     */
    public static function of(string $name): string
    {
        $titles = ['dr', 'dr.', 'mr', 'mr.', 'mrs', 'mrs.', 'miss', 'ms', 'ms.', 'prof', 'prof.', 'engr', 'engr.'];

        $parts = preg_split('/\s+/', trim($name)) ?: [];

        $skip = array_map(fn ($title) => rtrim($title, '.'), $titles);

        $parts = array_values(array_filter($parts, function (string $part) use ($skip) {
            $part = trim($part);

            return $part !== '' && ! in_array(strtolower(rtrim($part, '.')), $skip, true);
        }));

        if ($parts === []) {
            return 'EM';
        }

        $initials = mb_substr($parts[0], 0, 1);

        if (count($parts) > 1) {
            $initials .= mb_substr(end($parts), 0, 1);
        }

        return mb_strtoupper($initials);
    }
}
