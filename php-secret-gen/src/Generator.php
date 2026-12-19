<?php

declare(strict_types=1);

namespace SecretGen;

use InvalidArgumentException;

/**
 * Generates random passwords and passphrases using PHP's CSPRNG (random_int).
 */
final class Generator
{
    private const LOWER = 'abcdefghijklmnopqrstuvwxyz';
    private const UPPER = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    private const DIGITS = '0123456789';
    private const SYMBOLS = '!@#$%^&*()-_=+[]{};:,.?';

    private const WORDS = [
        'anchor', 'bamboo', 'candle', 'dragon', 'ember', 'falcon', 'glacier',
        'harbor', 'island', 'jungle', 'kettle', 'lantern', 'meadow', 'nebula',
        'orchid', 'pebble', 'quartz', 'river', 'saddle', 'thunder', 'umbrella',
        'velvet', 'willow', 'yonder', 'zephyr', 'copper', 'marble', 'cactus',
        'breeze', 'compass', 'horizon', 'lighthouse', 'monsoon', 'plateau',
        'sparrow', 'tundra', 'voyage', 'walnut', 'cinder', 'juniper',
    ];

    /**
     * Build a random password that contains at least one character from each
     * enabled character class.
     */
    public function password(
        int $length = 16,
        bool $symbols = true,
        bool $digits = true,
        bool $uppercase = true
    ): string {
        $classes = [self::LOWER];
        if ($uppercase) {
            $classes[] = self::UPPER;
        }
        if ($digits) {
            $classes[] = self::DIGITS;
        }
        if ($symbols) {
            $classes[] = self::SYMBOLS;
        }

        if ($length < count($classes)) {
            throw new InvalidArgumentException(
                sprintf('Length must be at least %d for the selected options.', count($classes))
            );
        }
        if ($length > 256) {
            throw new InvalidArgumentException('Length must be 256 or less.');
        }

        // Guarantee one character from every class, then fill from the full pool.
        $chars = [];
        foreach ($classes as $class) {
            $chars[] = $class[random_int(0, strlen($class) - 1)];
        }

        $pool = implode('', $classes);
        while (count($chars) < $length) {
            $chars[] = $pool[random_int(0, strlen($pool) - 1)];
        }

        return implode('', $this->shuffle($chars));
    }

    /**
     * Build a passphrase such as "marble-falcon-tundra-willow".
     */
    public function passphrase(int $words = 4, string $separator = '-'): string
    {
        if ($words < 2 || $words > 12) {
            throw new InvalidArgumentException('Word count must be between 2 and 12.');
        }

        $picked = [];
        for ($i = 0; $i < $words; $i++) {
            $picked[] = self::WORDS[random_int(0, count(self::WORDS) - 1)];
        }

        return implode($separator, $picked);
    }

    /**
     * Rough entropy estimate in bits for a password built from a pool size.
     */
    public function entropyBits(int $poolSize, int $length): float
    {
        return round($length * log($poolSize, 2), 1);
    }

    /**
     * Fisher-Yates shuffle using random_int.
     *
     * @param list<string> $items
     * @return list<string>
     */
    private function shuffle(array $items): array
    {
        for ($i = count($items) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            [$items[$i], $items[$j]] = [$items[$j], $items[$i]];
        }

        return $items;
    }
}
