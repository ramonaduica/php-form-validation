<?php

class Length implements Constraint
{
    public function __construct(private int $min, private int $max)
    {

    }

    public function validate(string $value): bool
    {
        return strlen($value) >= $this->min && strlen($value) <= $this->max;
    }

    public function getErrorMessage(): string
    {
        return "This field muse be between {$this->min} and {$this->max} characters long.";
    }
}