<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Username implements ValidationRule
{

   
    protected $minLength;
    protected $allowSpecialChars;

    public function __construct(int $minLength = 3, bool $allowSpecialChars = false)
    {
        $this->minLength = $minLength;
        $this->allowSpecialChars = $allowSpecialChars;  
        
    }
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Check minimum length
        if (strlen($value) < $this->minLength) {
            $fail("The {$attribute} must be at least {$this->minLength} characters long.");
            return;
        }

        // Check for valid characters
        if ($this->allowSpecialChars) {
            $pattern = '/^[a-zA-Z_@\-\.]+$/';
        } else {
            $pattern = '/^[a-zA-Z_]+$/';
        }

        if (!preg_match($pattern, $value)) {
            $fail("The {$attribute} contains invalid characters.");
            return;
        }
    }

}
