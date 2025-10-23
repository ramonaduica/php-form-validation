<?php

interface Constraint
{
    public function validate(string $value): bool;
    public function getErrorMessage(): string;
}