<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Book;
use app\models\Author;
use yii\data\ArrayDataProvider;

class ReportController extends Controller
{
    /**
     * Отключаем проверку CSRF для AJAX запросов
     */
    public function beforeAction($action)
    {
        $this->enableCsrfValidation = false;
        return parent::beforeAction($action);
    }

    /**
     * Главная страница отчетов
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Отчет: 10 авторов, выпустивших наибольшее количество книг за указанный год
     */
    public function actionTopAuthorsByYear($year = null)
    {
        // Если год не указан, используем текущий
        if ($year === null) {
            $year = date('Y');
        }
        
        // Валидация года
        $currentYear = date('Y');
        if (!is_numeric($year) || $year < 1000 || $year > $currentYear) {
            Yii::$app->session->setFlash('error', "Некорректный год. Пожалуйста, укажите год от 1000 до {$currentYear}");
            return $this->redirect(['index']);
        }
        
        // Получаем топ 10 авторов по количеству книг за указанный год
        $topAuthors = $this->getTopAuthorsByYear($year);
        
        // Создаем DataProvider для отображения в GridView
        $dataProvider = new ArrayDataProvider([
            'allModels' => $topAuthors,
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'attributes' => [
                    'books_count',
                    'full_name',
                ],
                'defaultOrder' => [
                    'books_count' => SORT_DESC,
                ],
            ],
        ]);
        
        // Для выбора года в форме
        $yearsList = $this->getYearsList();
        
        return $this->render('top-authors-by-year', [
            'dataProvider' => $dataProvider,
            'selectedYear' => $year,
            'yearsList' => $yearsList,
        ]);
    }
    
    /**
     * Получение топ авторов за год (API метод для AJAX)
     */
    public function actionApiTopAuthors($year = null)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        if ($year === null) {
            $year = date('Y');
        }
        
        $currentYear = date('Y');
        if (!is_numeric($year) || $year < 1000 || $year > $currentYear) {
            return [
                'success' => false,
                'message' => "Некорректный год. Укажите год от 1000 до {$currentYear}",
            ];
        }
        
        $topAuthors = $this->getTopAuthorsByYear($year);
        
        return [
            'success' => true,
            'year' => $year,
            'data' => $topAuthors,
        ];
    }
    
    /**
     * Запрос к базе данных для получения топ авторов
     */
    private function getTopAuthorsByYear($year)
    {
        // SQL запрос через Query Builder
        $query = (new \yii\db\Query())
            ->select([
                'authors.id',
                'authors.full_name',
                'COUNT(books.id) as books_count',
            ])
            ->from('authors')
            ->leftJoin('books', 'authors.id = books.author_id AND books.publication_year = :year', [':year' => $year])
            ->groupBy('authors.id, authors.full_name')
            ->orderBy(['books_count' => SORT_DESC, 'authors.full_name' => SORT_ASC])
            ->limit(10);
        
        $results = $query->all();
        
        // Получаем список книг для каждого автора
        foreach ($results as &$author) {
            $author['books'] = Book::find()
                ->select(['id', 'title', 'isbn'])
                ->where(['author_id' => $author['id'], 'publication_year' => $year])
                ->all();
        }
        
        return $results;
    }
    
    /**
     * Получение списка лет (за последние 50 лет)
     */
    private function getYearsList()
    {
        $currentYear = date('Y');
        $years = [];
        
        for ($i = $currentYear; $i >= $currentYear - 50; $i--) {
            $years[$i] = $i;
        }
        
        return $years;
    }
    
    /**
     * Экспорт отчета в CSV
     */
    public function actionExportCsv($year = null)
    {
        if ($year === null) {
            $year = date('Y');
        }
        
        $topAuthors = $this->getTopAuthorsByYear($year);
        
        // Устанавливаем заголовки для CSV файла
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="top_authors_' . $year . '.csv"');
        
        // Создаем вывод CSV
        $output = fopen('php://output', 'w');
        
        // Добавляем BOM для поддержки UTF-8 в Excel
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Заголовки
        fputcsv($output, ['Место', 'ID', 'ФИО Автора', 'Количество книг', 'Список книг']);
        
        // Данные
        $position = 1;
        foreach ($topAuthors as $author) {
            $booksList = [];
            foreach ($author['books'] as $book) {
                $booksList[] = $book->title;
            }
            
            fputcsv($output, [
                $position,
                $author['id'],
                $author['full_name'],
                $author['books_count'],
                implode('; ', $booksList),
            ]);
            $position++;
        }
        
        fclose($output);
        exit;
    }
}