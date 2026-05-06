<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\ActiveForm;

$this->title = 'Топ авторов по количеству книг за год';
$this->params['breadcrumbs'][] = ['label' => 'Отчеты', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="report-top-authors">
    <div class="row">
        <div class="col-md-12">
            <h1><?= Html::encode($this->title) ?></h1>
            <hr>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Выбор года</h3>
                </div>
                <div class="panel-body">
                    <?php $form = ActiveForm::begin([
                        'method' => 'get',
                        'action' => ['top-authors-by-year'],
                        'options' => ['class' => 'form-inline'],
                    ]); ?>
                    
                    <div class="form-group">
                        <?= Html::label('Год:', 'year', ['class' => 'control-label']) ?>
                        <?= Html::dropDownList('year', $selectedYear, $yearsList, [
                            'class' => 'form-control',
                            'style' => 'margin-left: 10px; margin-right: 10px;',
                        ]) ?>
                    </div>
                    
                    <div class="form-group">
                        <?= Html::submitButton('Показать', ['class' => 'btn btn-primary']) ?>
                    </div>
                    
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        Результаты за <?= Html::encode($selectedYear) ?> год
                    </h3>
                </div>
                <div class="panel-body">
                    <?php if ($dataProvider->getCount() > 0): ?>
                        <?= GridView::widget([
                            'dataProvider' => $dataProvider,
                            'columns' => [
                                [
                                    'class' => 'yii\grid\SerialColumn',
                                    'header' => 'Место',
                                ],
                                [
                                    'attribute' => 'full_name',
                                    'label' => 'ФИО Автора',
                                    'format' => 'raw',
                                    'value' => function($model) {
                                        return Html::a(
                                            Html::encode($model['full_name']), 
                                            ['author/view', 'id' => $model['id']],
                                            ['target' => '_blank']
                                        );
                                    },
                                ],
                                [
                                    'attribute' => 'books_count',
                                    'label' => 'Количество книг',
                                    'format' => 'raw',
                                    'value' => function($model) {
                                        $badgeClass = $model['books_count'] > 0 ? 'badge-success' : 'badge-default';
                                        return '<span class="badge ' . $badgeClass . '">' . $model['books_count'] . '</span>';
                                    },
                                ],
                                [
                                    'attribute' => 'books',
                                    'label' => 'Список книг',
                                    'format' => 'raw',
                                    'value' => function($model) {
                                        if (empty($model['books'])) {
                                            return '<span class="text-muted">Нет книг</span>';
                                        }
                                        $booksList = [];
                                        foreach ($model['books'] as $book) {
                                            $booksList[] = Html::a(
                                                Html::encode($book->title),
                                                ['book/view', 'id' => $book->id],
                                                ['target' => '_blank']
                                            );
                                        }
                                        return implode('<br>', $booksList);
                                    },
                                ],
                            ],
                            'summary' => 'Показано <b>{totalCount}</b> авторов из {totalCount}.',
                        ]); ?>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <strong>Внимание!</strong> Нет данных за <?= Html::encode($selectedYear) ?> год.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <?php if ($dataProvider->getCount() > 0): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Статистика</h3>
                </div>
                <div class="panel-body">
                    <?php
                    $totalBooks = 0;
                    $maxBooks = 0;
                    $maxAuthor = '';
                    foreach ($dataProvider->getModels() as $author) {
                        $totalBooks += $author['books_count'];
                        if ($author['books_count'] > $maxBooks) {
                            $maxBooks = $author['books_count'];
                            $maxAuthor = $author['full_name'];
                        }
                    }
                    ?>
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="well">
                                <h4>Всего книг</h4>
                                <p class="lead"><?= $totalBooks ?></p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="well">
                                <h4>Среднее количество книг</h4>
                                <p class="lead"><?= round($totalBooks / max($dataProvider->getCount(), 1), 1) ?></p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="well">
                                <h4>Лидер</h4>
                                <p class="lead">
                                    <?= Html::encode($maxAuthor) ?><br>
                                    <small><?= $maxBooks ?> книг(и)</small>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php
$this->registerCss("
    .badge-success {
        background-color: #5cb85c;
        padding: 5px 10px;
        font-size: 14px;
    }
    .badge-default {
        background-color: #777;
        padding: 5px 10px;
        font-size: 14px;
    }
    .well .lead {
        margin-bottom: 0;
        color: #337ab7;
    }
");
?>