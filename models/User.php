<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;
use yii\behaviors\TimestampBehavior;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * This is the model class for table "usuarios".
 *
 * @property int $id
 * @property string $email
 * @property string $senha_hash
 * @property string $auth_key
 * @property string|null $access_token
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Despesa[] $despesas
 */
class User extends ActiveRecord implements IdentityInterface
{
    public $senha;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'usuarios';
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
            [['email', 'senha'], 'required'],
            [['email'], 'email'],
            [['email'], 'unique'],
            [['email'], 'string', 'max' => 255],
            [['senha'], 'string', 'min' => 6],
            [['senha_hash', 'auth_key', 'access_token'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'email' => 'Email',
            'senha' => 'Senha',
            'senha_hash' => 'Hash da Senha',
            'auth_key' => 'Auth Key',
            'access_token' => 'Access Token',
            'created_at' => 'Criado em',
            'updated_at' => 'Atualizado em',
        ];
    }

    public function getDespesas()
    {
        return $this->hasMany(Despesa::class, ['usuario_id' => 'id']);
    }

    /**
     * {@inheritdoc}
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->isNewRecord || !empty($this->senha)) {
                $this->senha_hash = Yii::$app->security->generatePasswordHash($this->senha);
                $this->generateAuthKey();
            }
            return true;
        }
        return false;
    }

    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->senha_hash);
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id]);
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        try {
            $decoded = JWT::decode($token, new Key(Yii::$app->params['jwt']['key'], 'HS256'));
            return static::findOne(['id' => $decoded->user_id]);
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function findByEmail($email)
    {
        return static::findOne(['email' => $email]);
    }

    public static function findByUsername($username)
    {
        return static::findByEmail($username);
    }

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->getPrimaryKey();
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey()
    {
        return $this->auth_key;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    public function generateJwtToken()
    {
        $payload = [
            'user_id' => $this->id,
            'email' => $this->email,
            'iat' => time(),
            'exp' => time() + (7 * 24 * 60 * 60),
        ];

        return JWT::encode($payload, Yii::$app->params['jwt']['key'], 'HS256');
    }

    public static function login($email, $password)
    {
        $user = static::findByEmail($email);
        if ($user && $user->validatePassword($password)) {
            $user->access_token = $user->generateJwtToken();
            $user->save(false);
            return $user;
        }
        return null;
    }
}