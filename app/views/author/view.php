<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\grid\GridView;

$this->title = $model->full_name;
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="author-view">
    <div class="row">
        <div class="col-md-12">
            <h1><?= Html::encode($this->title) ?></h1>
            
            <p>
                <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
                <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger',
                    'data' => [
                        'confirm' => 'Вы уверены, что хотите удалить этого автора?',
                        'method' => 'post',
                    ],
                ]) ?>
                <?= Html::a('Назад к списку', ['index'], ['class' => 'btn btn-default']) ?>
            </p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    'id',
                    'full_name',
                    [
                        'attribute' => 'booksCount',
                        'label' => 'Количество книг',
                        'value' => $model->getBooks()->count(),
                    ],
                    'created_at:datetime',
                    'updated_at:datetime',
                ],
            ]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <h2>Книги автора</h2>
            
            <?= GridView::widget([
                'dataProvider' => $booksDataProvider,
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    [
                        'attribute' => 'title',
                        'format' => 'raw',
                        'value' => function($model) {
                            return Html::a(Html::encode($model->title), ['book/view', 'id' => $model->id]);
                        },
                    ],
                    'publication_year',
                    'isbn',
                    [
                        'attribute' => 'cover_image',
                        'format' => 'raw',
                        'value' => function($model) {
                            if ($model->cover_image) {
                                return Html::img($model->getCoverUrl(), ['style' => 'height: 50px;']);
                            }
                            return 'Нет обложки';
                        },
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'controller' => 'book',
                        'template' => '{view} {update} {delete}',
                    ],
                ],
            ]); ?>
            
            <?= Html::a('Добавить книгу', ['book/create', 'author_id' => $model->id], ['class' => 'btn btn-success']) ?>
        </div>
    </div>
</div>