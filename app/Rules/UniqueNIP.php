<?php

namespace App\Rules;

use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Validation\ValidationRule;

class UniqueNip implements ValidationRule
{
    protected ?int $ignoreId;
    protected ?string $entity;

    public function __construct(?int $ignoreId = null, ?string $entity = null)
    {
        $this->ignoreId = $ignoreId;
        $this->entity = $entity;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $existsInKepsek = DB::table('kepseks')
            ->where('nip', $value)
            ->when($this->entity === 'kepsek' && !is_null($this->ignoreId), fn($query) => $query->where('id', '!=', $this->ignoreId))
            ->exists();

        $existsInOperator = DB::table('operators')
            ->where('nip', $value)
            ->when($this->entity === 'operator' && !is_null($this->ignoreId), fn($query) => $query->where('id', '!=', $this->ignoreId))
            ->exists();

        if ($existsInKepsek || $existsInOperator) {
            $fail('NIP sudah digunakan.');
        }
    }
}
