<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class FileTypeValidate implements ValidationRule
{
    /** @var array<int, string> */
    protected array $extensions;

    public function __construct(array $extensions)
    {
        $this->extensions = array_map(fn ($ext) => strtolower((string) $ext), $extensions);
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile) {
            $fail("The {$attribute} must be a valid uploaded file.");

            return;
        }

        $clientExt = strtolower((string) $value->getClientOriginalExtension());
        if (! in_array($clientExt, $this->extensions, true)) {
            $fail("The {$attribute} file type is not supported.");
        }
    }
}
