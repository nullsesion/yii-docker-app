<?php

namespace app\controllers;

use Yii;
use app\models\Book;
use app\models\Author;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class BookController extends Controller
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
     * Список всех книг
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Book::find()->with('author'),
            'sort' => [
                'defaultOrder' => [
                    'created_at' => SORT_DESC,
                ],
            ],
            'pagination' => [
                'pageSize' => 12,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Просмотр одной книги
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }


    public function actionCreate($author_id = null)
    {
        $model = new Book();
        $authors = Author::find()->orderBy('full_name')->all();
        
        if ($author_id) {
            $model->author_id = $author_id;
        }

        if ($model->load(Yii::$app->request->post())) {
            // Получаем загруженный файл
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
            
            // Валидируем модель
            if ($model->validate()) {
                // Загружаем изображение
                if ($model->uploadImage()) {
                    if ($model->save(false)) { // false - не нужно повторно валидировать
                        Yii::$app->session->setFlash('success', 'Книга успешно создана');
                        return $this->redirect(['view', 'id' => $model->id]);
                    }
                } else {
                    // Если не удалось загрузить изображение, но другие данные валидны
                    if ($model->save(false)) {
                        Yii::$app->session->setFlash('success', 'Книга успешно создана без обложки');
                        return $this->redirect(['view', 'id' => $model->id]);
                    }
                }
            }
            
            // Если есть ошибки, выводим их
            if ($model->errors) {
                Yii::$app->session->setFlash('error', 'Ошибка при создании книги: ' . json_encode($model->errors));
            }
    }

    return $this->render('create', [
        'model' => $model,
        'authors' => $authors,
    ]);
}

/**
 * Обновление книги
 */
public function actionUpdate($id)
{
    $model = $this->findModel($id);
    $authors = Author::find()->orderBy('full_name')->all();
    $oldImage = $model->cover_image;

    if ($model->load(Yii::$app->request->post())) {
        // Получаем загруженный файл
        $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
        
        // Валидируем модель
        if ($model->validate()) {
            // Если загружен новый файл
            if ($model->imageFile !== null) {
                if ($model->uploadImage()) {
                    // Обновляем запись
                    if ($model->save(false)) {
                        Yii::$app->session->setFlash('success', 'Книга успешно обновлена');
                        return $this->redirect(['view', 'id' => $model->id]);
                    }
                } else {
                    $model->cover_image = $oldImage;
                    if ($model->save(false)) {
                        Yii::$app->session->setFlash('warning', 'Книга обновлена, но обложка не загружена');
                        return $this->redirect(['view', 'id' => $model->id]);
                    }
                }
            } else {
                // Нет нового файла, сохраняем старую обложку
                $model->cover_image = $oldImage;
                if ($model->save(false)) {
                    Yii::$app->session->setFlash('success', 'Книга успешно обновлена');
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            }
        }
        
        // Если есть ошибки, выводим их
        if ($model->errors) {
            Yii::$app->session->setFlash('error', 'Ошибка при обновлении книги: ' . json_encode($model->errors));
        }
    }

    return $this->render('update', [
        'model' => $model,
        'authors' => $authors,
    ]);
}
    /**
     * Удаление книги
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Книга успешно удалена');
        return $this->redirect(['index']);
    }

    /**
     * Удаление обложки
     */
    public function actionDeleteCover($id)
    {
        $model = $this->findModel($id);
        
        if ($model->cover_image) {
            $filePath = Yii::getAlias('@webroot/uploads/') . $model->cover_image;
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $model->cover_image = null;
            $model->save(false);
            Yii::$app->session->setFlash('success', 'Обложка удалена');
        }
        
        return $this->redirect(['update', 'id' => $model->id]);
    }

    /**
     * Поиск книги по ISBN
     */
    public function actionSearchByIsbn()
    {
        $isbn = Yii::$app->request->get('isbn');
        $book = Book::find()->where(['isbn' => $isbn])->one();
        
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        return $book ? $book->toArray() : null;
    }

    protected function findModel($id)
    {
        if (($model = Book::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Страница не найдена');
    }
}