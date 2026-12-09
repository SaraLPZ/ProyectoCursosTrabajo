<?php

namespace App\Http\Requests\Settings;

use App\Concerns\ProfileValidationRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
<<<<<<< HEAD
use Illuminate\Support\Str;
=======
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e

class ProfileUpdateRequest extends FormRequest
{
    use ProfileValidationRules;

    /**
<<<<<<< HEAD
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        if (config('fortify.lowercase_usernames') && is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower($this->input('email'))]);
        }
    }

    /**
=======
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return $this->profileRules($this->user()->id);
    }
}
