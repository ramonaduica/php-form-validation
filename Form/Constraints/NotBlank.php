<?php

require_once 'Constraint.php';
class NotBlank implements Constraint
{
    public function validate(string $value): bool
    {
        return !empty($value);
    }

    public function getErrorMessage(): string
    {
        return "This field should not be blank";
    }
}