<?php

use app\models\Forms\AuthorForm;

/**
 * @var AuthorForm $authorForm
 */

?>

    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">Добавление автора</h3>
        </div>
        <div class="panel-body admin_affiliate">
            <?= $this->render('_form', ['authorForm' => $authorForm]) ?>
        </div>
    </div>