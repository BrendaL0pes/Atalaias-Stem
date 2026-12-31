<?php

declare(strict_types=1);

namespace Atalaia\Support;

final class Validator
{
    /** @var array<string, string> */
    private array $errors = [];

    public function required(string $field, mixed $value, string $label): self
    {
        if ($value === null) {
            $this->errors[$field] = "{$label} é obrigatório.";
            return $this;
        }

        if (is_string($value) && trim($value) === '') {
            $this->errors[$field] = "{$label} é obrigatório.";
        } elseif (is_array($value) && $value === []) {
            $this->errors[$field] = "{$label} é obrigatório.";
        }

        return $this;
    }

    public function email(string $field, mixed $value, string $label = 'E-mail'): self
    {
        if (isset($this->errors[$field]) || !is_string($value) || trim($value) === '') {
            return $this;
        }

        if (filter_var(trim($value), FILTER_VALIDATE_EMAIL) === false) {
            $this->errors[$field] = "{$label} inválido.";
        }

        return $this;
    }

    public function minLength(string $field, mixed $value, int $min, string $label): self
    {
        if (isset($this->errors[$field]) || !is_string($value) || trim($value) === '') {
            return $this;
        }

        $length = function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
        if ($length < $min) {
            $this->errors[$field] = "{$label} deve ter pelo menos {$min} caracteres.";
        }

        return $this;
    }

    public function maxLength(string $field, mixed $value, int $max, string $label): self
    {
        if (isset($this->errors[$field]) || !is_string($value) || trim($value) === '') {
            return $this;
        }

        $length = function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
        if ($length > $max) {
            $this->errors[$field] = "{$label} deve ter no máximo {$max} caracteres.";
        }

        return $this;
    }

    /**
     * @param string[] $allowed
     */
    public function inList(string $field, mixed $value, array $allowed, string $label): self
    {
        if (isset($this->errors[$field]) || $value === null || $value === '') {
            return $this;
        }

        if (!is_string($value) || !in_array($value, $allowed, true)) {
            $this->errors[$field] = "{$label} possui um valor inválido.";
        }

        return $this;
    }

    public function accepted(string $field, mixed $value, string $label): self
    {
        if ($value !== true && $value !== 1 && $value !== '1' && $value !== 'true') {
            $this->errors[$field] = "É necessário aceitar {$label}.";
        }

        return $this;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function passes(): bool
    {
        return $this->errors === [];
    }

    /**
     * @return array<string, string>
     */
    public function errors(): array
    {
        return $this->errors;
    }
}
