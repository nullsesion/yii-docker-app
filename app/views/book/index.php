<?php

use yii\helpers\Html;
use yii\widgets\ListView;
use yii\widgets\LinkPager;

$this->title = 'Книги';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="book-index">
    <div class="row">
        <div class="col-md-12">
            <div class="pull-right">
                <?= Html::a('<i class="glyphicon glyphicon-plus"></i> Добавить книгу', ['create'], ['class' => 'btn btn-success']) ?>
            </div>
            <h1><?= Html::encode($this->title) ?></h1>
        </div>
    </div>

    <div class="row">
        <?= ListView::widget([
            'dataProvider' => $dataProvider,
            'itemView' => '_book_item',
            'layout' => "{items}\n<div class='col-md-12'>{pager}</div>",
            'itemOptions' => ['class' => 'col-md-3 col-sm-4 col-xs-6'],
            'pager' => [
                'class' => LinkPager::class, // Используем встроенный LinkPager
                'options' => ['class' => 'pagination pull-right'],
            ],
        ]) ?>
    </div>
</div>

<?php
$this->registerCss("
    .book-item {
        margin-bottom: 20px;
        transition: transform 0.3s, box-shadow 0.3s;
        height: 100%;
    }
    .book-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .book-cover {
        text-align: center;
        overflow: hidden;
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8f9fa;
    }
    .book-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .book-caption {
        padding: 10px;
    }
    .book-title {
        height: 50px;
        overflow: hidden;
        margin-bottom: 10px;
    }
    .book-description {
        height: 60px;
        overflow: hidden;
        color: #666;
        font-size: 12px;
    }
");
?>