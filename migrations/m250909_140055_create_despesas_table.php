<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%despesas}}`.
 */
class m250909_140055_create_despesas_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%despesas}}', [
            'id' => $this->primaryKey(),
            'usuario_id' => $this->integer()->notNull(),
            'categoria_id' => $this->integer()->notNull(),
            'descricao' => $this->string(255)->notNull(),
            'valor' => $this->decimal(10, 2)->notNull(),
            'data_despesa' => $this->date()->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk-despesas-usuario_id',
            '{{%despesas}}',
            'usuario_id',
            '{{%usuarios}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-despesas-categoria_id',
            '{{%despesas}}',
            'categoria_id',
            '{{%categorias}}',
            'id',
            'CASCADE'
        );

        $this->createIndex('idx-despesas-usuario_id', '{{%despesas}}', 'usuario_id');
        $this->createIndex('idx-despesas-categoria_id', '{{%despesas}}', 'categoria_id');
        $this->createIndex('idx-despesas-data_despesa', '{{%despesas}}', 'data_despesa');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-despesas-categoria_id', '{{%despesas}}');
        $this->dropForeignKey('fk-despesas-usuario_id', '{{%despesas}}');
        $this->dropTable('{{%despesas}}');
    }
}
