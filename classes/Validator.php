<?php
declare(strict_types=1);

/**
 * Small fluent validator. Only the first error per field is kept.
 *
 *   $v = (new Validator($data))->required('email', 'Email')->email('email');
 *   if ($v->fails()) { $v->errors(); }
 */
final class Validator
{
    private array $errors = [];

    public function __construct(private array $data) {}

    public function required(string $field, string $label): self
    {
        if (trim((string) ($this->data[$field] ?? '')) === '') {
            $this->fail($field, "$label is required.");
        }
        return $this;
    }

    public function email(string $field, string $label = 'Email'): self
    {
        $value = (string) ($this->data[$field] ?? '');
        if ($value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->fail($field, "Enter a valid $label address.");
        }
        return $this;
    }

    public function minLength(string $field, int $min, string $label): self
    {
        $value = (string) ($this->data[$field] ?? '');
        if ($value !== '' && mb_strlen($value) < $min) {
            $this->fail($field, "$label must be at least $min characters.");
        }
        return $this;
    }

    public function maxLength(string $field, int $max, string $label): self
    {
        if (mb_strlen((string) ($this->data[$field] ?? '')) > $max) {
            $this->fail($field, "$label must be $max characters or fewer.");
        }
        return $this;
    }

    public function matches(string $field, string $other, string $label): self
    {
        if (($this->data[$field] ?? '') !== ($this->data[$other] ?? '')) {
            $this->fail($field, "$label do not match.");
        }
        return $this;
    }

    public function fail(string $field, string $message): self
    {
        $this->errors[$field] ??= $message;
        return $this;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
