<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "categorias".
 *
 * @property int $id
 * @property string $nome
 * @property string $created_at
 *
 * @property Despesa[] $despesas
 */
class Categoria extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'categorias';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'updatedAtAttribute' => false,
                'value' => new \yii\db\Expression('NOW()'),
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nome'], 'required'],
            [['nome'], 'string', 'max' => 100],
            [['nome'], 'in', 'range' => ['alimentação', 'transporte', 'lazer']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nome' => 'Nome',
            'created_at' => 'Criado em',
        ];
    }

    public function getDespesas()
    {
        return $this->hasMany(Despesa::class, ['categoria_id' => 'id']);
    }

    public static function getListaCategorias()
    {
        return [
            'alimentação' => 'Alimentação',
            'transporte' => 'Transporte',
            'lazer' => 'Lazer',
        ];
    }
}
