<?php

namespace App\Support;

enum ComplianceBadge: string
{
    case Platinum = 'platinum';
    case Gold = 'gold';
    case Silver = 'silver';
    case Bronze = 'bronze';
    case Pembinaan = 'pembinaan';

    public static function fromScore(float $score): self
    {
        if ($score >= 100.0) {
            return self::Platinum;
        }
        if ($score >= 80.0) {
            return self::Gold;
        }
        if ($score >= 60.0) {
            return self::Silver;
        }
        if ($score >= 40.0) {
            return self::Bronze;
        }

        return self::Pembinaan;
    }

    public function label(): string
    {
        return match ($this) {
            self::Platinum => 'Platinum (Sangat Patuh)',
            self::Gold => 'Gold (Patuh)',
            self::Silver => 'Silver (Cukup)',
            self::Bronze => 'Bronze (Kurang)',
            self::Pembinaan => 'Perlu Pembinaan',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::Platinum => 'Platinum',
            self::Gold => 'Gold',
            self::Silver => 'Silver',
            self::Bronze => 'Bronze',
            self::Pembinaan => 'Pembinaan',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Platinum => '💎',
            self::Gold => '🥇',
            self::Silver => '🥈',
            self::Bronze => '🥉',
            self::Pembinaan => '⚠️',
        };
    }

    public function minScore(): float
    {
        return match ($this) {
            self::Platinum => 100.0,
            self::Gold => 80.0,
            self::Silver => 60.0,
            self::Bronze => 40.0,
            self::Pembinaan => 0.0,
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Platinum => 'bg-indigo-50 text-indigo-700 border-indigo-200/60 dark:bg-indigo-950/70 dark:text-indigo-300 dark:border-indigo-800/60',
            self::Gold => 'bg-emerald-50 text-emerald-700 border-emerald-200/60 dark:bg-emerald-950/70 dark:text-emerald-300 dark:border-emerald-800/60',
            self::Silver => 'bg-sky-50 text-sky-700 border-sky-200/60 dark:bg-sky-950/70 dark:text-sky-300 dark:border-sky-800/60',
            self::Bronze => 'bg-amber-50 text-amber-700 border-amber-200/60 dark:bg-amber-950/70 dark:text-amber-300 dark:border-amber-800/60',
            self::Pembinaan => 'bg-rose-50 text-rose-700 border-rose-200/60 dark:bg-rose-950/70 dark:text-rose-300 dark:border-rose-800/60',
        };
    }
}
