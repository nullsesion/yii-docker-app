<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\web\UploadedFile;
use yii\db\Expression;

class Book extends ActiveRecord
{
    public $imageFile;

    public static function tableName()
    {
        return 'books';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    public function rules()
    {
        return [
            [['title', 'author_id'], 'required'],
            [['publication_year'], 'integer', 'min' => 1000, 'max' => date('Y')],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 255],
            [['isbn'], 'string', 'max' => 20],
            [['isbn'], 'unique'],
            [['cover_image'], 'string', 'max' => 255],
            [['author_id'], 'exist', 'targetClass' => Author::class, 'targetAttribute' => 'id'],
            [['imageFile'], 'image', 'extensions' => 'png, jpg, jpeg, webp', 'maxSize' => 5 * 1024 * 1024, 'skipOnEmpty' => true],
            [['created_at', 'updated_at'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название книги',
            'publication_year' => 'Год издания',
            'description' => 'Краткое описание',
            'isbn' => 'ISBN',
            'cover_image' => 'Обложка',
            'author_id' => 'Автор',
            'authorName' => 'Автор',
            'imageFile' => 'Обложка',
            'created_at' => 'Дата создания',
            'updated_at' => 'Дата обновления',
        ];
    }

    public function getAuthor()
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }

    public function getAuthorName()
    {
        return $this->author ? $this->author->full_name : 'Не указан';
    }

    /**
     * Загрузить изображение
     */
    public function uploadImage()
    {
        // Проверяем, был ли загружен файл
        if ($this->imageFile === null) {
            return true; // Нет файла для загрузки
        }
        
        // Проверяем ошибки загрузки
        if ($this->imageFile->hasError) {
            Yii::error('Ошибка загрузки файла: ' . $this->imageFile->error);
            return false;
        }
        
        // Проверяем, что файл существует
        if ($this->imageFile->tempName === null || !file_exists($this->imageFile->tempName)) {
            Yii::error('Временный файл не существует: ' . $this->imageFile->tempName);
            return false;
        }
        
        // Создаем директорию если её нет
        $uploadPath = Yii::getAlias('@webroot/uploads/');
        if (!is_dir($uploadPath)) {
            if (!mkdir($uploadPath, 0777, true)) {
                Yii::error('Не удалось создать директорию для загрузок: ' . $uploadPath);
                return false;
            }
        }
        
        // Генерируем уникальное имя файла
        $filename = time() . '_' . uniqid() . '.' . $this->imageFile->extension;
        $filePath = $uploadPath . $filename;
        
        // Сохраняем файл
        if ($this->imageFile->saveAs($filePath)) {
            // Удаляем старый файл если есть
            if ($this->cover_image && !empty($this->cover_image)) {
                $oldFilePath = $uploadPath . $this->cover_image;
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }
            $this->cover_image = $filename;
            return true;
        }
        
        Yii::error('Не удалось сохранить файл: ' . $filePath);
        return false;
    }

    /**
     * Получить URL обложки
     */
    public function getCoverUrl()
    {
        if ($this->cover_image && !empty($this->cover_image)) {
            $filePath = Yii::getAlias('@webroot/uploads/') . $this->cover_image;
            if (file_exists($filePath)) {
                return Yii::getAlias('@web/uploads/') . $this->cover_image;
            }
        }
        return Yii::getAlias('@web/img/no-cover.jpg');
    }

    public function beforeDelete()
    {
        if (parent::beforeDelete()) {
            if ($this->cover_image && !empty($this->cover_image)) {
                $filePath = Yii::getAlias('@webroot/uploads/') . $this->cover_image;
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
            return true;
        }
        return false;
    }
    
    /**
     * Проверка наличия обложки
     */
    public function hasCover()
    {
        return !empty($this->cover_image) && file_exists(Yii::getAlias('@webroot/uploads/') . $this->cover_image);
    }
}