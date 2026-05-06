<?php

use yii\helpers\Html;
use yii\helpers\Url;

$coverUrl = $model->getCoverUrl();
?>

<div class="thumbnail book-item">
    <div class="book-cover">
        <img src="<?= $coverUrl ?>" alt="<?= Html::encode($model->title) ?>">
    </div>
    <div class="caption book-caption">
        <div class="book-title">
            <h4><?= Html::a(Html::encode($model->title), ['view', 'id' => $model->id]) ?></h4>
        </div>
        <p>
            <strong>Автор:</strong> 
            <?= Html::a(Html::encode($model->authorName), ['author/view', 'id' => $model->author_id]) ?>
        </p>
        <p><strong>Год:</strong> <?= $model->publication_year ?: 'Не указан' ?></p>
        <p><strong>ISBN:</strong> <?= $model->isbn ?: 'Не указан' ?></p>
        <div class="book-description">
            <?= Html::encode(mb_substr($model->description, 0, 100)) ?>
        </div>
        <p class="text-center">
            <?= Html::a('Подробнее', ['view', 'id' => $model->id], ['class' => 'btn btn-primary btn-sm btn-block']) ?>
        </p>
    </div>
</div>