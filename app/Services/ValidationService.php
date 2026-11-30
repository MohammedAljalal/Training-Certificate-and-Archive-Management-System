<?php
// app/Services/ValidationService.php

namespace App\Services;

class ValidationService
{
    private array $errors = [];
    private array $data   = [];

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function required(string $field, string $label): static
    {
        if (! isset($this->data[$field]) || trim((string)$this->data[$field]) === '') {
            $this->errors[$field] = "$label is required.";
        }
        return $this;
    }

    public function email(string $field, string $label): static
    {
        if (isset($this->data[$field]) && ! empty($this->data[$field])) {
            if (! filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
                $this->errors[$field] = "$label must be a valid email address.";
            }
        }
        return $this;
    }

    public function minLength(string $field, int $min, string $label): static
    {
        if (isset($this->data[$field]) && mb_strlen($this->data[$field]) < $min) {
            $this->errors[$field] = "$label must be at least $min characters.";
        }
        return $this;
    }

    public function maxLength(string $field, int $max, string $label): static
    {
        if (isset($this->data[$field]) && mb_strlen($this->data[$field]) > $max) {
            $this->errors[$field] = "$label must not exceed $max characters.";
        }
        return $this;
    }

    public function date(string $field, string $label): static
    {
        if (! empty($this->data[$field])) {
            $d = \DateTime::createFromFormat('Y-m-d', $this->data[$field]);
            if (! $d || $d->format('Y-m-d') !== $this->data[$field]) {
                $this->errors[$field] = "$label must be a valid date (YYYY-MM-DD).";
            }
        }
        return $this;
    }

    public function dateAfter(string $field, string $afterField, string $label, string $afterLabel): static
    {
        if (! empty($this->data[$field]) && ! empty($this->data[$afterField])) {
            if ($this->data[$field] <= $this->data[$afterField]) {
                $this->errors[$field] = "$label must be after $afterLabel.";
            }
        }
        return $this;
    }

    public function in(string $field, array $allowed, string $label): static
    {
        if (isset($this->data[$field]) && ! in_array($this->data[$field], $allowed, true)) {
            $this->errors[$field] = "Invalid value for $label.";
        }
        return $this;
    }

    public function passes(): bool { return empty($this->errors); }
    public function fails(): bool  { return ! empty($this->errors); }
    public function errors(): array { return $this->errors; }

    public function firstError(): string
    {
        return reset($this->errors) ?: '';
    }

    public static function make(array $data): static
    {
        return new static($data);
    }
}
