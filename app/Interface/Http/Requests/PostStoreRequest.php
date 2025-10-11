<?php

declare(strict_types=1);

namespace App\Interface\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

use function is_string;

final class PostStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'category_id' => ['nullable', 'uuid', 'exists:categories,id'],
            'tags' => ['sometimes', 'string'], // "laravel,php"
        ];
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
}
