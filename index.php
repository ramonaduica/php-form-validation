<?php

require_once 'Form/Form.php';
require_once 'Form/FormTypes/InputField.php';
require_once 'Form/FormTypes/Textarea.php';
require_once 'Form/FormTypes/Checkbox.php';

$action = '/doStuff';
$method = 'POST';
$form = new Form($action, $method);

$form->addField(new InputField('nume'));
$form->addField(new InputField('prenume'));
$form->addField(new Textarea('adresa'));
$form->addField(new Checkbox('termeni_si_conditii'));

$form->display();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form->handleRequest($POST);
}