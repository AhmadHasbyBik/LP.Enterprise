<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\GuardsSpam;
use App\Models\Lead;
use App\Support\Edition;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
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
            ...collect(['name', 'company', 'position', 'message'])
                ->filter(fn (string $key) => is_string($this->input($key)))
                ->mapWithKeys(fn (string $key) => [$key => trim(strip_tags((string) $this->input($key)))])
                ->all(),
        ]);
    }

    public function rules(): array
    {
        return [
            // Langkah 1 — kebutuhan
            'needs' => ['required', 'array', 'min:1', 'max:8'],
            'needs.*' => ['string', Rule::in(array_keys(Lead::NEEDS))],
            'service_id' => ['nullable', 'integer', Rule::exists('services', 'id')],
            // Langkah 2 — detail
            'company' => ['required', 'string', 'max:150'],
            'company_size' => ['nullable', Rule::in(array_keys(Lead::COMPANY_SIZES))],
            'budget' => ['nullable', Rule::in(array_keys(Lead::BUDGETS))],
            'timeline' => ['nullable', Rule::in(array_keys(Lead::TIMELINES))],
            'message' => ['nullable', 'string', 'max:3000'],
            // Langkah 3 — data diri
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'phone' => ['required', 'string', 'regex:'.Edition::pick('/^\+?\d{8,16}$/', '/^\+?\d{7,15}$/')],
            'position' => ['nullable', 'string', 'max:120'],
            'consent' => ['accepted'],
            // Atribusi
            'utm' => ['nullable', 'array'],
            'utm.*' => ['nullable', 'string', 'max:150'],
            'landing_page' => ['nullable', 'string', 'max:500'],
            'referrer' => ['nullable', 'string', 'max:500'],
            ...$this->spamRules(),
        ];
    }

    public function attributes(): array
    {
        return __('site.contact.attributes');
    }
}
