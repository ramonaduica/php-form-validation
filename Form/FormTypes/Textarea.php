<?php

require_once __DIR__ . '/../Constraints/Length.php';
class Textarea extends AbstractField
{
    public function __construct(string $label)
    {
        parent::__construct($label, [new Length(5, 255)]);
    }

    public function render(): string
    {
        return "<textarea name='$this->label' id='$this->label'></textarea><br>";
    }
}