<?php

declare(strict_types=1);

namespace App\Interface\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use function is_string;

final class ListPostsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'author_id' => ['sometimes', 'uuid'],
            'tags' => ['sometimes', 'string'],           // comma: "laravel,ddd,php"
            'category_ids' => ['sometimes', 'string'],   // comma: "uuid1,uuid2"
            'category_slugs' => ['sometimes', 'string'], // comma: "tech,life"
        ];
    }

    public function authorId(): ?string
    {
        $v = $this->input('author_id');

        return is_string($v) && $v !== '' ? $v : null;
    }

    public function page(): int
    {
        $v = $this->integer('page');

        return $v > 0 ? $v : 1;
    }

    public function perPage(): int
    {
        $v = $this->integer('per_page');

        if ($v < 1) {
            return 15;
        }

        return $v > 100 ? 100 : $v;
    }

    /**
     * @return list<string>
     */
    public function tagSlugs(): array
    {
        $raw = $this->input('tags', '');
        $s = is_string($raw) ? $raw : '';

        if ($s === '') {
            return [];
        }
        $parts = array_map('trim', explode(',', $s));
        /** @var list<string> $clean */
        $clean = array_values(array_filter($parts, static fn (string $v): bool => $v !== ''));

        return $clean;
    }

    /**
     * @return list<string>
     */
    public function categoryIds(): array
    {
        $raw = $this->input('category_ids', '');
        $s = is_string($raw) ? $raw : '';

        if ($s === '') {
            return [];
        }
        $parts = array_map('trim', explode(',', $s));
        /** @var list<string> $clean */
        $clean = array_values(array_filter($parts, static fn (string $v): bool => $v !== ''));

        return $clean;
    }

    /**
     * @return list<string>
     */
    public function categorySlugs(): array
    {
        $raw = $this->input('category_slugs', '');
        $s = is_string($raw) ? $raw : '';

        if ($s === '') {
            return [];
        }
        $parts = array_map('trim', explode(',', $s));
        /** @var list<string> $clean */
        $clean = array_values(array_filter($parts, static fn (string $v): bool => $v !== ''));

        return $clean;
    }
}
