<?php

namespace app\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\Response;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\ContentNegotiator;
use yii\filters\Cors;
use app\models\User;

class AuthController extends Controller
{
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
            'except' => ['register', 'login'],
        ];

        return $behaviors;
    }

    public function actionRegister()
    {
        $user = new User();
        $user->load(Yii::$app->request->post(), '');

        if ($user->validate() && $user->save()) {
            return [
                'message' => 'Usuário registrado com sucesso',
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email,
                    'created_at' => $user->created_at,
                ],
            ];
        }

        Yii::$app->response->statusCode = 422;
        return [
            'message' => 'Erro na validação dos dados',
            'errors' => $user->errors,
        ];
    }

    public function actionLogin()
    {
        $request = Yii::$app->request;
        $email = $request->post('email');
        $senha = $request->post('senha');

        if (empty($email) || empty($senha)) {
            Yii::$app->response->statusCode = 422;
            return ['message' => 'Email e senha são obrigatórios'];
        }

        $user = User::login($email, $senha);

        if ($user) {
            return [
                'message' => 'Login realizado com sucesso',
                'access_token' => $user->access_token,
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email,
                ],
            ];
        }

        Yii::$app->response->statusCode = 401;
        return ['message' => 'Credenciais inválidas'];
    }

    public function actionLogout()
    {
        $user = Yii::$app->user->identity;
        if ($user) {
            $user->access_token = null;
            $user->save(false);
        }

        return ['message' => 'Logout realizado com sucesso'];
    }
}
