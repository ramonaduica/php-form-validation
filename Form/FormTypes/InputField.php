<?php

require_once 'AbstractField.php';
require_once __DIR__ . '/../Constraints/NotBlank.php';
class InputField extends AbstractField
{

    public function __construct(string $label)
    {
        parent::__construct($label, [new NotBlank()]);
    }
    public function render(): string
    {
        return "<label for='$this->label'>$this->label</label><input type='text' name='$this->label' id='{$this->label}'><br>";
    }
}