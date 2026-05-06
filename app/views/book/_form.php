<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
?>

<div class="book-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'placeholder' => 'Введите название книги']) ?>

    <?= $form->field($model, 'author_id')->dropDownList(
        ArrayHelper::map($authors, 'id', 'full_name'),
        ['prompt' => 'Выберите автора']
    ) ?>

    <?= $form->field($model, 'publication_year')->textInput([
        'type' => 'number', 
        'min' => 1000, 
        'max' => date('Y'),
        'placeholder' => date('Y')
    ]) ?>

    <?= $form->field($model, 'isbn')->textInput([
        'maxlength' => true, 
        'placeholder' => '978-5-17-118910-1'
    ])->hint('Уникальный идентификатор книги') ?>

    <?= $form->field($model, 'description')->textarea([
        'rows' => 6,
        'placeholder' => 'Краткое описание книги...'
    ]) ?>

    <?= $form->field($model, 'imageFile')->fileInput([
        'accept' => 'image/*',
        'class' => 'form-control'
    ])->hint('Допустимые форматы: PNG, JPG, JPEG, WEBP. Максимальный размер: 5MB') ?>
    
    <?php if ($model->cover_image): ?>
        <div class="form-group">
            <label class="control-label">Текущая обложка</label><br>
            <div class="well well-sm" style="display: inline-block;">
                <img src="<?= $model->getCoverUrl() ?>" alt="Обложка" style="max-height: 150px; max-width: 100%;">
            </div>
            <?= Html::a('Удалить обложку', ['delete-cover', 'id' => $model->id], [
                'class' => 'btn btn-danger btn-sm',
                'data' => [
                    'confirm' => 'Вы уверены, что хотите удалить обложку?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    <?php endif; ?>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Создать' : 'Сохранить', [
            'class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary'
        ]) ?>
        <?= Html::a('Отмена', ['index'], ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>