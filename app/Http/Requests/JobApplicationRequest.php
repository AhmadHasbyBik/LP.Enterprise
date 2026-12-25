<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\GuardsSpam;
use App\Support\Edition;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class JobApplicationRequest extends FormRequest
{
    use GuardsSpam;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => strtolower(trim((string) $this->input('email'))),
            'phone' => $this->filled('phone') ? preg_replace('/[^\d+]/', '', (string) $this->input('phone')) : null,
            ...collect(['name', 'cover_letter'])
                ->filter(fn (string $key) => is_string($this->input($key)))
                ->mapWithKeys(fn (string $key) => [$key => trim(strip_tags((string) $this->input($key)))])
                ->all(),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'phone' => ['required', 'string', 'regex:'.Edition::pick('/^\+?\d{8,16}$/', '/^\+?\d{7,15}$/')],
            'linkedin_url' => ['nullable', 'url:https', 'max:250'],
            'portfolio_url' => ['nullable', 'url:http,https', 'max:250'],
            'cover_letter' => ['nullable', 'string', 'max:4000'],
            'cv' => ['required', File::types(config('site.uploads.cv_mimes'))->max(config('site.uploads.cv_max_kb'))],
            'consent' => ['accepted'],
            ...$this->spamRules(),
        ];
    }

    public function attributes(): array
    {
        return __('site.careers.attributes');
    }
}
