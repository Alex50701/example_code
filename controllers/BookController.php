<?php

namespace app\controllers;

use app\components\BaseController;
use app\Entities\AuthorToBook\AuthorToBookRepository;
use app\Entities\Book\BookFileRepository;
use app\Entities\Book\BookRepository;
use app\models\Forms\BookForm;
use app\Services\BookManageService;
use yii\data\ArrayDataProvider;
use yii\filters\AccessControl;
use yii\web\Request;
use yii\web\Response;
use yii\web\Session;

class BookController extends BaseController
{
    public function __construct(
        $id,
        $module,
        private readonly BookRepository $bookRepository,
        private readonly BookManageService $bookManageService,
        private readonly AuthorToBookRepository $authorToBookRepository,
        private readonly BookFileRepository $bookFileRepository,
        $config = []
    )
    {
        parent::__construct($id, $module, $config);
    }

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['index'],
                        'allow' => true,
                        'roles' => ['guest'],
                    ],
                    [
                        'actions' => ['index', 'create', 'update', 'delete'],
                        'allow' => true,
                        'roles' => ['user'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $books = $this->bookRepository->findAll();

        $dataProvider = new ArrayDataProvider([
            'allModels' => $books->getCollection(),
        ]);
        return $this->render('index', [
            'authors' => $dataProvider,
        ]);
    }

    /**
     * @throws \Throwable
     */
    public function actionCreate(Request $request): Response|string
    {
        $form = new BookForm();
        if ($form->load($request->post()) && $form->validate()) {
            $this->bookManageService->create($form);
            return $this->redirect('index');
        }
        return $this->render('create',
            ['authorForm' => $form]
        );
    }

    public function actionUpdate(int $id, Request $request, Session $session): Response|string
    {
        $book = $this->bookRepository->get($id);
        $authorToBooks =$this->authorToBookRepository->findAllByBookId($book->id);
        $bookFile = $this->bookFileRepository->findOneByBookId($book->id);

        $form = new BookForm($book, $authorToBooks->getAuthorsIds(), $bookFile);

        if ($form->load($request->post()) && $form->validate()) {
            try {
                $this->bookManageService->edit($book->id, $form);
                return $this->redirect('index');
            } catch (\RuntimeException $e) {
                $session->setFlash('error', $e->getMessage());
            }
        }
        return $this->render('update',
            ['authorForm' => $form]
        );
    }

    public function actionDelete(int $id, Session $session): Response
    {
        try {
            $this->bookManageService->remove($id);
        } catch (\RuntimeException $e) {
            $session->setFlash('error', $e->getMessage());
        }

        return $this->redirect('index');
    }

}