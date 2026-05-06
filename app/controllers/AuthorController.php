<?php

namespace app\controllers;

use Yii;
use app\models\Author;
use app\models\Book;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class AuthorController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
            'access' => [
                'class' => AccessControl::class,
                'only' => ['create', 'update', 'delete'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Список всех авторов
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Author::find(),
            'sort' => [
                'defaultOrder' => [
                    'full_name' => SORT_ASC,
                ],
            ],
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Просмотр автора и его книг
     */
    public function actionView($id)
    {
        $author = $this->findModel($id);
        
        $booksDataProvider = new ActiveDataProvider([
            'query' => Book::find()->where(['author_id' => $id]),
            'sort' => [
                'defaultOrder' => [
                    'publication_year' => SORT_DESC,
                ],
            ],
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);

        return $this->render('view', [
            'model' => $author,
            'booksDataProvider' => $booksDataProvider,
        ]);
    }

    /**
     * Создание автора
     */
    public function actionCreate()
    {
        $model = new Author();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Автор успешно создан');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Обновление автора
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Автор успешно обновлен');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Удаление автора
     */
    public function actionDelete($id)
    {
        $author = $this->findModel($id);
        $booksCount = $author->getBooks()->count();
        
        if ($booksCount > 0) {
            Yii::$app->session->setFlash('error', "Нельзя удалить автора, у которого есть {$booksCount} книг. Сначала удалите книги.");
        } else {
            $author->delete();
            Yii::$app->session->setFlash('success', 'Автор успешно удален');
        }
        
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = Author::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Страница не найдена');
    }
}