<?php
abstract class AbstractField
{
    protected string $label;

    /**
     * @var Constraint[]
     */
    protected array $constraints = [];
    protected mixed $value = null;
    protected array $errors = [];

    public function __construct(string $label, array $constraints = [])
    {
        $this->label = $label;
        $this->constraints = $constraints;
    }

    public function setValue($value): void
    {
        $this->value = $value;
    }

    public function validate(): bool
    {
        $this->errors = [];

        foreach ($this->constraints as $constraint) {
            if (!$constraint->validate($this->value)) {
                $this->errors = $constraint->getErrorMessage();
            }
        }
    }

    public function getErrors()
    {
        return $this->errors;
    }

    abstract public function render(): string;
}