<?php

namespace app\controllers;

use app\components\BaseController;
use app\Entities\Author\AuthorRepository;
use app\Entities\UserSubscription\UserSubscriptionRepository;
use app\models\Forms\AuthorForm;
use app\Services\AuthorMangeService;
use app\Services\UserSubscriptionManageService;
use yii\data\ArrayDataProvider;
use yii\filters\AccessControl;
use yii\web\Request;
use yii\web\Response;
use yii\web\Session;

class AuthorController extends BaseController
{
    public function __construct(
        $id,
        $module,
        private readonly AuthorRepository $authorRepository,
        private readonly AuthorMangeService $authorMangeService,
        private readonly UserSubscriptionManageService $userSubscriptionManageService,
        private readonly UserSubscriptionRepository $userSubscriptionRepository,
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
                        'actions' => ['index', 'subscribe',],
                        'allow' => true,
                        'roles' => ['guest'],
                    ],
                    [
                        'actions' => ['index' , 'subscribe', 'create', 'update', 'delete'],
                        'allow' => true,
                        'roles' => ['user'],
                    ],
                ],
            ],
        ];
    }


    public function actionIndex(): string
    {
        $authors = $this->authorRepository->findAll();

        $dataProvider = new ArrayDataProvider([
            'allModels' => $authors->getCollection(),
        ]);
        return $this->render('index', [
            'authors' => $dataProvider,
        ]);
    }

    public function actionCreate(Request $request): Response|string
    {
        $form = new AuthorForm();
        if ($form->load($request->post()) && $form->validate()) {
            $this->authorMangeService->create($form);
            return $this->redirect('index');
        }
        return $this->render('create',
            ['form' => $form]
        );
    }

    public function actionUpdate(int $id, Request $request, Session $session): Response|string
    {
        $authors = $this->authorRepository->get($id);

        $form = new AuthorForm($authors);

        if ($form->load($request->post()) && $form->validate()) {
            try {
            $this->authorMangeService->edit($authors->id, $form);
            return $this->redirect('index');
            } catch (\RuntimeException $e) {
                $session->setFlash('error', $e->getMessage());
            }
        }
        return $this->render('update',
            ['form' => $form]
        );
    }

    public function actionDelete(int $id, Session $session): Response
    {
        try {
            $this->authorMangeService->remove($id);
        } catch (\RuntimeException $e) {
            $session->setFlash('error', $e->getMessage());
        }

        return $this->redirect('index');
    }

    public function actionSubscribe(int $authorId, Session $session): Response
    {
        $userId = \Yii::$app->user->getId();

        if ($this->userSubscriptionRepository->existByUserIdAndAuthorId($userId, $authorId))
        {
            $session->setFlash('error', 'Вы уже подписаны на этого автора');
        }else{
            $this->userSubscriptionManageService->create($userId, $authorId);
        }

        return $this->redirect('index');
    }
}