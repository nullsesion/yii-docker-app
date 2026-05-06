<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="book-view">
    <div class="row">
        <div class="col-md-12">
            <h1><?= Html::encode($this->title) ?></h1>
            
            <p>
                <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => 'Вы уверены, что хотите удалить эту книгу?',
                        'method' => 'post',
                    ],
                ]) ?>
                <?= Html::a('Назад к списку', ['index'], ['class' => 'btn btn-default']) ?>
            </p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Обложка</h3>
                </div>
                <div class="panel-body text-center">
                    <img src="<?= $model->getCoverUrl() ?>" alt="<?= Html::encode($model->title) ?>" style="max-width: 100%; max-height: 400px;">
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'title',
                    [
                        'attribute' => 'author_id',
                        'label' => 'Автор',
                        'value' => Html::a($model->authorName, ['author/view', 'id' => $model->author_id]),
                        'format' => 'raw',
                    ],
                    [
                        'attribute' => 'publication_year',
                        'label' => 'Год издания',
                    ],
                    'isbn',
                    [
                        'attribute' => 'description',
                        'label' => 'Описание',
                        'format' => 'ntext',
                    ],
                    [
                        'attribute' => 'created_at',
                        'label' => 'Дата создания',
                        'format' => 'datetime',
                    ],
                    [
                        'attribute' => 'updated_at',
                        'label' => 'Дата обновления',
                        'format' => 'datetime',
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>