<?php

namespace tests\unit\models;

use app\models\LoginForm;

class LoginFormTest extends \Codeception\Test\Unit
{
    private $model;

    protected function _after()
    {
        \Yii::$app->user->logout();
    }

    public function testLoginNoUser()
    {
        $this->model = new LoginForm([
            'username' => 'not_existing_username',
            'password' => 'not_existing_password',
        ]);

        verify($this->model->login())->false();
        verify(\Yii::$app->user->isGuest)->true();
    }

    public function testLoginWrongPassword()
    {
        $this->model = new LoginForm([
            'username' => 'demo',
            'password' => 'wrong_password',
        ]);

        verify($this->model->login())->false();
        verify(\Yii::$app->user->isGuest)->true();
        verify($this->model->errors)->arrayHasKey('password');
    }

    public function testLoginCorrect()
    {
        // Cria usuário válido para teste de login
        $user = new \app\models\User();
        $user->email = 'demo@test.com';
        $user->senha = 'demo123';
        $user->save();
        
        // Cria form de login com credenciais válidas
        $this->model = new LoginForm([
            'username' => 'demo@test.com',
            'password' => 'demo123',
        ]);

        // Busca o usuário criado
        $foundUser = \app\models\User::findByUsername('demo@test.com');
        // Verifica que usuário foi encontrado
        $this->assertNotNull($foundUser, 'Usuário deveria ser encontrado');
        
        // Verifica que senha valida corretamente
        $this->assertTrue($foundUser->validatePassword('demo123'), 'Senha deveria validar');
        
        // Verifica que form de login é válido
        $this->assertTrue($this->model->validate(), 'LoginForm deveria validar: ' . print_r($this->model->errors, true));
        
        // Executa o login
        $loginResult = $this->model->login();
        // Verifica que login foi bem-sucedido
        $this->assertTrue($loginResult, 'Login deveria funcionar');
        // Verifica que usuário não é mais guest (está logado)
        $this->assertFalse(\Yii::$app->user->isGuest, 'Usuário não deveria ser guest');
    }

}
