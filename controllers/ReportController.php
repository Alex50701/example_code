<?php

namespace app\controllers;

use app\components\BaseController;
use app\Entities\Author\AuthorRepository;
use yii\data\ArrayDataProvider;

class ReportController extends BaseController
{
    public function __construct(
        $id,
        $module,
        private readonly AuthorRepository $authorRepository,
        $config = []
    )
    {
        parent::__construct($id, $module, $config);
    }

    public function actionIndex(): string
    {
        $authors = $this->authorRepository->findTop10byYear(2025);

        $dataProvider = new ArrayDataProvider([
            'allModels' => $authors->getCollection(),
        ]);
        return $this->render('index', [
            'authors' => $dataProvider,
        ]);
    }
}