<?php

use app\models\Forms\AuthorForm;
use yii\widgets\ActiveForm;
use yii\helpers\Html;

/**
 * @var AuthorForm $authorForm
 */

$form = ActiveForm::begin([
    'options'     => [
        'autocomplete' => "off",
    ],
]); ?>

<?= $form->field($authorForm, 'family')->textInput() ?>
<?= $form->field($authorForm, 'firstName')->textInput() ?>
<?= $form->field($authorForm, 'secondName')->textInput() ?>


    <div class="form-group">
        <div class="col-sm-6 col-sm-offset-3">
            <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
            <?= Html::a('Отмена', 'index', ['class' => 'btn btn-default']) ?>
        </div>
    </div>
<?php
ActiveForm::end(); ?>