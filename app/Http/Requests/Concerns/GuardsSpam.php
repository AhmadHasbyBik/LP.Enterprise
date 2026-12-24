<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Validator;

/**
 * Honeypot + waktu pengisian minimum untuk menangkal bot sederhana.
 */
trait GuardsSpam
{
    protected int $minimumSeconds = 3;

    protected function spamRules(): array
    {
        return [
            'website' => ['nullable', 'max:0'],
            'started_at' => ['nullable', 'integer'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (filled($this->input('website'))) {
                $validator->errors()->add('website', __('site.validation.spam'));

                return;
            }

            $started = (int) $this->input('started_at');

            if ($started > 0 && (now()->timestamp - $started) < $this->minimumSeconds) {
                $validator->errors()->add('form', __('site.validation.too_fast'));
            }
        });
    }
}
