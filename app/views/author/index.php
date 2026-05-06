<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

$this->title = 'Авторы';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="author-index">
    <div class="row">
        <div class="col-md-12">
            <div class="pull-right">
                <?= Html::a('<i class="glyphicon glyphicon-plus"></i> Добавить автора', ['create'], ['class' => 'btn btn-success']) ?>
            </div>
            <h1><?= Html::encode($this->title) ?></h1>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    
                    [
                        'attribute' => 'full_name',
                        'format' => 'raw',
                        'value' => function($model) {
                            return Html::a(Html::encode($model->full_name), ['view', 'id' => $model->id]);
                        },
                    ],
                    
                    [
                        'attribute' => 'booksCount',
                        'label' => 'Количество книг',
                        'value' => function($model) {
                            $count = $model->getBooksCount();
                            // Правильное склонение для русского языка
                            $word = 'книг';
                            if ($count % 10 == 1 && $count % 100 != 11) {
                                $word = 'книга';
                            } elseif ($count % 10 >= 2 && $count % 10 <= 4 && ($count % 100 < 10 || $count % 100 >= 20)) {
                                $word = 'книги';
                            }
                            return $count . ' ' . $word;
                        },
                        'format' => 'html',
                    ],
                    
                    [
                        'attribute' => 'created_at',
                        'label' => 'Дата добавления',
                        'format' => 'datetime',
                        'value' => function($model) {
                            return $model->created_at;
                        },
                    ],
                    
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {update} {delete}',
                        'buttons' => [
                            'view' => function($url, $model) {
                                return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', 
                                    ['view', 'id' => $model->id], 
                                    ['title' => 'Просмотр']
                                );
                            },
                            'update' => function($url, $model) {
                                return Html::a('<span class="glyphicon glyphicon-pencil"></span>', 
                                    ['update', 'id' => $model->id], 
                                    ['title' => 'Редактировать']
                                );
                            },
                            'delete' => function($url, $model) {
                                return Html::a('<span class="glyphicon glyphicon-trash"></span>', 
                                    ['delete', 'id' => $model->id], 
                                    [
                                        'title' => 'Удалить',
                                        'data' => [
                                            'confirm' => 'Вы уверены, что хотите удалить этого автора?',
                                            'method' => 'post',
                                        ],
                                    ]
                                );
                            },
                        ],
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>

<?php
// Добавьте CSS для улучшения внешнего вида
$this->registerCss("
    .grid-view table {
        margin-top: 20px;
    }
    .grid-view th {
        background-color: #f5f5f5;
    }
");
?>