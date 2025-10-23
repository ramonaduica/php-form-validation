<?php
/** @var Form $form */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>interviu-form</title>
</head>
<body>
    <form action="<?php $form->getAction() ?>" method="<?php $form->getMethod() ?>">
        <?php $form->renderForm(); ?>
        <button type="submit">Submit</button>
    </form>

</body>

</html>
