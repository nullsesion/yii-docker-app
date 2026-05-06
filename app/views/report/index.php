<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Отчеты';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="report-index">
    <div class="row">
        <div class="col-md-12">
            <h1><?= Html::encode($this->title) ?></h1>
            <hr>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h3 class="panel-title">Доступные отчеты</h3>
                </div>
                <div class="panel-body">
                    <div class="list-group">
                        <?= Html::a(
                            '<i class="glyphicon glyphicon-stats"></i> Топ 10 авторов по количеству книг за год',
                            ['top-authors-by-year'],
                            ['class' => 'list-group-item list-group-item-action']
                        ) ?>
                        <div class="list-group-item text-muted">
                            <small>Отчет показывает 10 авторов, выпустивших наибольшее количество книг за указанный год.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$this->registerCss("
    .list-group-item-action:hover {
        background-color: #f5f5f5;
    }
");
?>