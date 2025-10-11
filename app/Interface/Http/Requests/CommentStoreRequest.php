<?php

declare(strict_types=1);

namespace App\Interface\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class CommentStoreRequest extends FormRequest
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
            'body' => ['required', 'string', 'max:2000'],
        ];
    }
}
