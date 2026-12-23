<?php

namespace App\Http\Requests\Admin\Media;

use Illuminate\Foundation\Http\FormRequest;

class ReplaceMediaFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:'.($this->replacesDocument() ? 'pdf' : 'jpg,jpeg,png,webp'), 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'file.mimes' => $this->replacesDocument()
                ? 'A PDF can only be replaced with another PDF.'
                : 'An image can only be replaced with another image (JPG, PNG or WebP).',
        ];
    }

    /** The public path stays the same, so its extension decides what may take its place. */
    private function replacesDocument(): bool
    {
        return strtolower(pathinfo($this->route('media')->path, PATHINFO_EXTENSION)) === 'pdf';
    }
}
