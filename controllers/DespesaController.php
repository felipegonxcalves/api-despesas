<?php

namespace app\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\web\Response;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\ContentNegotiator;
use yii\filters\Cors;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use app\models\Despesa;

class DespesaController extends ActiveController
{
    public $modelClass = 'app\models\Despesa';

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['contentNegotiator'] = [
            'class' => ContentNegotiator::class,
            'formats' => [
                'application/json' => Response::FORMAT_JSON,
            ],
        ];

        $behaviors['corsFilter'] = [
            'class' => Cors::class,
            'cors' => [
                'Origin' => ['*'],
                'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'HEAD', 'OPTIONS'],
                'Access-Control-Request-Headers' => ['*'],
                'Access-Control-Allow-Credentials' => true,
                'Access-Control-Max-Age' => 86400,
            ],
        ];

        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
        ];

        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();
        unset($actions['index'], $actions['view'], $actions['create'], $actions['update'], $actions['delete']);
        return $actions;
    }

    public function actionIndex()
    {
        $searchModel = new Despesa();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return [
            'despesas' => $dataProvider->getModels(),
            'pagination' => [
                'totalCount' => $dataProvider->totalCount,
                'pageCount' => $dataProvider->pagination->pageCount,
                'currentPage' => $dataProvider->pagination->page + 1,
                'perPage' => $dataProvider->pagination->pageSize,
            ],
        ];
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        
        if (!$model->pertenceAoUsuario()) {
            throw new ForbiddenHttpException('Você não tem permissão para acessar esta despesa.');
        }

        return $model;
    }

    public function actionCreate()
    {
        $model = new Despesa();
        $model->usuario_id = Yii::$app->user->id;
        $model->load(Yii::$app->request->post(), '');

        if ($model->validate() && $model->save()) {
            Yii::$app->response->statusCode = 201;
            return [
                'message' => 'Despesa criada com sucesso',
                'despesa' => $model,
            ];
        }

        Yii::$app->response->statusCode = 422;
        return [
            'message' => 'Erro na validação dos dados',
            'errors' => $model->errors,
        ];
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        
        if (!$model->pertenceAoUsuario()) {
            throw new ForbiddenHttpException('Você não tem permissão para editar esta despesa.');
        }

        $model->load(Yii::$app->request->post(), '');

        if ($model->validate() && $model->save()) {
            return [
                'message' => 'Despesa atualizada com sucesso',
                'despesa' => $model,
            ];
        }

        Yii::$app->response->statusCode = 422;
        return [
            'message' => 'Erro na validação dos dados',
            'errors' => $model->errors,
        ];
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        if (!$model->pertenceAoUsuario()) {
            throw new ForbiddenHttpException('Você não tem permissão para excluir esta despesa.');
        }

        if ($model->delete()) {
            Yii::$app->response->statusCode = 200;
            return ['message' => 'Despesa excluída com sucesso'];
        }

        Yii::$app->response->statusCode = 500;
        return ['message' => 'Erro ao excluir a despesa'];
    }

    protected function findModel($id)
    {
        if (($model = Despesa::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('A despesa solicitada não foi encontrada.');
    }
}
