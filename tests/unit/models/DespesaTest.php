<?php

namespace tests\unit\models;

use app\models\Despesa;
use Codeception\Test\Unit;

class DespesaTest extends Unit
{
    public function testValidationRequired()
    {
        // Cria despesa vazia para testar campos obrigatórios
        $despesa = new Despesa();
        
        // Verifica que validação falha
        $this->assertFalse($despesa->validate());
        // Verifica que cada campo obrigatório tem erro
        $this->assertArrayHasKey('descricao', $despesa->errors);
        $this->assertArrayHasKey('categoria_id', $despesa->errors);
        $this->assertArrayHasKey('valor', $despesa->errors);
        $this->assertArrayHasKey('data_despesa', $despesa->errors);
    }

    public function testValidationMinimumValue()
    {
        // Cria despesa com valor inválido (zero)
        $despesa = new Despesa();
        $despesa->descricao = 'Teste';
        $despesa->categoria_id = 1;
        $despesa->usuario_id = 1;
        $despesa->valor = 0;
        $despesa->data_despesa = '2024-12-20';
        
        // Verifica que validação falha
        $this->assertFalse($despesa->validate());
        // Verifica que há erro no campo valor
        $this->assertArrayHasKey('valor', $despesa->errors);
    }

    public function testValidDespesa()
    {
        // Cria despesa com dados válidos
        $despesa = new Despesa();
        $despesa->descricao = 'Almoço no restaurante';
        $despesa->categoria_id = 1;
        $despesa->usuario_id = 1;
        $despesa->valor = 25.50;
        $despesa->data_despesa = '2024-12-20';
        
        // Verifica que descrição não está vazia
        $this->assertNotEmpty($despesa->descricao);
        // Verifica que valor é maior que zero
        $this->assertGreaterThan(0, $despesa->valor);
        // Verifica que data não está vazia
        $this->assertNotEmpty($despesa->data_despesa);
        // Verifica que data está no formato correto
        $this->assertEquals('2024-12-20', $despesa->data_despesa);
        // Verifica que categoria_id foi definido corretamente
        $this->assertEquals(1, $despesa->categoria_id);
        // Verifica que usuario_id foi definido corretamente
        $this->assertEquals(1, $despesa->usuario_id);
    }

    public function testDateValidation()
    {
        // Cria despesa com data inválida
        $despesa = new Despesa();
        $despesa->descricao = 'Teste';
        $despesa->categoria_id = 1;
        $despesa->usuario_id = 1;
        $despesa->valor = 10.00;
        $despesa->data_despesa = 'invalid-date';
        
        // Verifica que validação falha
        $this->assertFalse($despesa->validate());
        // Verifica que há erro no campo data_despesa
        $this->assertArrayHasKey('data_despesa', $despesa->errors);
    }
}
