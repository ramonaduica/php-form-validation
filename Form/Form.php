<?php

class Form
{
    private array $fields = [];

    public function __construct(private readonly string $action, private readonly string $method)
    {
    }

    public function addField(AbstractField $field):void
    {
        $this->fields[] = $field;
    }

    public function renderForm(): void
    {
        /**
         * @var AbstractField $this->fields
         */
        foreach ($this->fields as $field) {
            /**
             * @var AbstractField $field
             */
            echo $field->render();
            if (!empty($field->getErrors())) {
                foreach ($field->getErrors() as $error) {
                    echo "<p style='color:red'>{$error}</p>";
                }
            }
            echo "<br>";
        }
    }

    public function display()
    {
        $form = $this;
        include 'form_view.php';
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function handleRequest(array $requestData): void
    {
        foreach ($this->fields as $field) {
            /**
             * @var AbstractField $field
             */
//            if (isset($requestData[$field->label])) {
//                $field->setValue($requestData[$field->label]);
//            }
        }
    }

    public function validate(): bool
    {
        $isValid = true;
        foreach ($this->fields as $field) {
            /**
             * @var AbstractField $field
             */
            if (!$field->validate()) {
                $isValid = false;
            }
        }
        return $isValid;
    }
}