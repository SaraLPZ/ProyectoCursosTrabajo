<?php

namespace App\Concerns;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
<<<<<<< HEAD
use Illuminate\Validation\Rules\Unique;
=======
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e

trait ProfileValidationRules
{
    /**
     * Get the validation rules used to validate user profiles.
     *
<<<<<<< HEAD
     * @return array<string, array<int, Unique|ValidationRule|array<mixed>|string>>
=======
     * @return array<string, array<int, ValidationRule|array<mixed>|string>>
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
     */
    protected function profileRules(?int $userId = null): array
    {
        return [
            'name' => $this->nameRules(),
            'email' => $this->emailRules($userId),
        ];
    }

    /**
     * Get the validation rules used to validate user names.
     *
<<<<<<< HEAD
     * @return array<int, Unique|ValidationRule|array<mixed>|string>
=======
     * @return array<int, ValidationRule|array<mixed>|string>
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
     */
    protected function nameRules(): array
    {
        return ['required', 'string', 'max:255'];
    }

    /**
     * Get the validation rules used to validate user emails.
     *
<<<<<<< HEAD
     * @return array<int, Unique|ValidationRule|array<mixed>|string>
=======
     * @return array<int, ValidationRule|array<mixed>|string>
>>>>>>> 7f2f03c5203c4735b2166d80c9b58bd6d6342f4e
     */
    protected function emailRules(?int $userId = null): array
    {
        return [
            'required',
            'string',
            'email',
            'max:255',
            $userId === null
                ? Rule::unique(User::class)
                : Rule::unique(User::class)->ignore($userId),
        ];
    }
}
