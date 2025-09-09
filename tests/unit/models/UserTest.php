<?php

namespace tests\unit\models;

use app\models\User;
use Codeception\Test\Unit;

class UserTest extends Unit
{
    public function testFindUserByEmail()
    {
        // Cria um usuário para teste
        $user = new User();
        $user->email = 'test@exemplo.com';
        $user->senha = '123456';
        $user->save();

        // Busca o usuário pelo email
        $foundUser = User::findByEmail('test@exemplo.com');
        
        // Verifica que o usuário foi encontrado
        verify($foundUser)->notEmpty();
        // Verifica que o email está correto
        verify($foundUser->email)->equals('test@exemplo.com');
    }

    public function testFailToValidateUserWithWrongEmailFormat()
    {
        // Cria usuário com email inválido
        $user = new User();
        $user->email = 'invalid-email';
        $user->senha = '123456';

        // Verifica que a validação falha
        $this->assertFalse($user->validate());
        // Verifica que há erro no campo email
        $this->assertArrayHasKey('email', $user->errors);
    }

    public function testFailToValidateUserWithShortPassword()
    {
        // Cria usuário com senha muito curta
        $user = new User();
        $user->email = 'test@example.com';
        $user->senha = '123';

        // Verifica que a validação falha
        $this->assertFalse($user->validate());
        // Verifica que há erro no campo senha
        $this->assertArrayHasKey('senha', $user->errors);
    }

    public function testPasswordValidation()
    {
        // Cria usuário com senha válida
        $user = new User();
        $user->email = 'test@example.com';
        $user->senha = 'validpassword123';
        
        // Gera hash da senha manualmente para teste
        $user->senha_hash = \Yii::$app->security->generatePasswordHash($user->senha);
        
        // Verifica que senha correta é validada como verdadeira
        verify($user->validatePassword('validpassword123'))->true();
        // Verifica que senha incorreta é validada como falsa
        verify($user->validatePassword('wrongpassword'))->false();
    }

    public function testJwtTokenGeneration()
    {
        // Cria usuário para gerar token
        $user = new User();
        $user->id = 1;
        $user->email = 'test@example.com';
        
        // Gera token JWT
        $token = $user->generateJwtToken();
        
        // Verifica que token foi gerado (não está vazio)
        verify($token)->notEmpty();
        // Verifica que token é uma string
        verify(is_string($token))->true();
    }
}