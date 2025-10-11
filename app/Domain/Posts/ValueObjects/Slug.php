<?php

declare(strict_types=1);

namespace App\Domain\Posts\ValueObjects;

use InvalidArgumentException;

final class Slug
{
    private function __construct(public string $value) {}

    public static function fromString(string $v): self
    {
        $v = trim($v);

        if ($v === '') {
            throw new InvalidArgumentException('Empty slug');
        }

        return new self(self::normalize($v));
    }

    public static function fromTitle(string $title): self
    {
        return new self(self::normalize($title));
    }

    private static function normalize(string $s): string
    {
        $s = mb_strtolower($s);
        $s = preg_replace('/[^\p{L}\p{Nd}]+/u', '-', $s);
        $s = trim($s ?? '', '-');

        return $s ?: 'n-a';
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
