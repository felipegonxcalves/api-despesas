<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;
use yii\data\ActiveDataProvider;

/**
 * This is the model class for table "despesas".
 *
 * @property int $id
 * @property int $usuario_id
 * @property int $categoria_id
 * @property string $descricao
 * @property float $valor
 * @property string $data_despesa
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Categoria $categoria
 * @property User $usuario
 */
class Despesa extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'despesas';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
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
            [['usuario_id', 'categoria_id', 'descricao', 'valor', 'data_despesa'], 'required'],
            [['usuario_id', 'categoria_id'], 'integer'],
            [['valor'], 'number', 'min' => 0.01],
            [['data_despesa'], 'date', 'format' => 'php:Y-m-d'],
            [['descricao'], 'string', 'max' => 255],
            [['categoria_id'], 'exist', 'skipOnError' => true, 'targetClass' => Categoria::class, 'targetAttribute' => ['categoria_id' => 'id']],
            [['usuario_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['usuario_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'usuario_id' => 'Usuário ID',
            'categoria_id' => 'Categoria',
            'descricao' => 'Descrição',
            'valor' => 'Valor',
            'data_despesa' => 'Data da Despesa',
            'created_at' => 'Criado em',
            'updated_at' => 'Atualizado em',
        ];
    }

    public function getCategoria()
    {
        return $this->hasOne(Categoria::class, ['id' => 'categoria_id']);
    }

    public function getUsuario()
    {
        return $this->hasOne(User::class, ['id' => 'usuario_id']);
    }

    /**
     * {@inheritdoc}
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert && !$this->usuario_id) {
                $this->usuario_id = Yii::$app->user->id;
            }
            return true;
        }
        return false;
    }

    public function search($params)
    {
        $query = Despesa::find()
            ->where(['usuario_id' => Yii::$app->user->id])
            ->with(['categoria']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
            'sort' => ['defaultOrder' => ['data_despesa' => SORT_DESC]],
        ]);

        if (!empty($params['categoria_id'])) {
            $query->andFilterWhere(['categoria_id' => $params['categoria_id']]);
        }

        if (!empty($params['descricao'])) {
            $query->andFilterWhere(['like', 'descricao', $params['descricao']]);
        }

        if (!empty($params['data_despesa'])) {
            $query->andFilterWhere(['data_despesa' => $params['data_despesa']]);
        }

        if (!empty($params['mes']) && !empty($params['ano'])) {
            $query->andWhere([
                'YEAR(data_despesa)' => $params['ano'],
                'MONTH(data_despesa)' => $params['mes'],
            ]);
        } elseif (!empty($params['ano'])) {
            $query->andWhere(['YEAR(data_despesa)' => $params['ano']]);
        }

        if (!empty($params['data_inicio'])) {
            $query->andWhere(['>=', 'data_despesa', $params['data_inicio']]);
        }
        
        if (!empty($params['data_fim'])) {
            $query->andWhere(['<=', 'data_despesa', $params['data_fim']]);
        }

        return $dataProvider;
    }

    public function pertenceAoUsuario()
    {
        return $this->usuario_id == Yii::$app->user->id;
    }

    public function toArray(array $fields = [], array $expand = [], $recursive = true)
    {
        $data = parent::toArray($fields, $expand, $recursive);
        
        if ($this->categoria) {
            $data['categoria_nome'] = $this->categoria->nome;
        }
        
        $data['valor'] = (float) $this->valor;
        
        return $data;
    }
}
