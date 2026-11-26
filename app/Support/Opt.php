<?php

namespace App\Support;

use App\Models\Student;

/** Kumpulan pilihan dropdown yang dipakai berulang. */
class Opt
{
    public static function gender(): array
    {
        return ['L' => 'Laki-laki', 'P' => 'Perempuan'];
    }

    public static function religions(): array
    {
        return array_combine(Student::RELIGIONS, Student::RELIGIONS);
    }

    public static function same(array $values): array
    {
        return array_combine($values, $values);
    }

    public static function grades(): array
    {
        return ['10' => 'Kelas X', '11' => 'Kelas XI', '12' => 'Kelas XII'];
    }

    public static function yesNo(): array
    {
        return ['1' => 'Ya', '0' => 'Tidak'];
    }

    public static function years(int $back = 12, int $forward = 1): array
    {
        $y = (int) date('Y');
        $out = [];
        for ($i = $y + $forward; $i >= $y - $back; $i--) {
            $out[(string) $i] = (string) $i;
        }

        return $out;
    }

    public static function tones(): array
    {
        return ['emerald', 'indigo', 'sky', 'amber', 'rose', 'violet', 'teal', 'orange', 'pink'];
    }
}
