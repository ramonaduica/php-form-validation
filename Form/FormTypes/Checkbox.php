<?php

class Checkbox extends AbstractField
{

    public function render(): string
    {
        return "<label for='$this->label'>$this->label</label><input type='checkbox' name='$this->label' id='{$this->label}'><br>";
    }
}