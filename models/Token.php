<?php
declare(strict_types=1);

/*
 * This file is part of the Dektrium project.
 *
 * (c) Dektrium project <http://github.com/dektrium/>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace AlexeiKaDev\Yii2User\models;

use AlexeiKaDev\Yii2User\models\enums\TokenType;
use AlexeiKaDev\Yii2User\traits\ModuleTrait;
use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\helpers\Url;

/**
 * Token Active Record model.
 *
 * @property int $user_id
 * @property string $code
 * @property int $created_at
 * @property int|TokenType $type Token type (stored as integer in DB)
 * @property-read string $url
 * @property-read bool $isExpired
 * @property-read User|null $user Relation defined by getUser(). Null if user does not exist.
 *
 * @author Dmitry Erofeev <dmeroff@gmail.com>
 */
class Token extends ActiveRecord
{
    use ModuleTrait;

    /** @inheritdoc */
    public function rules()
    {
        return [
            [['user_id', 'type'], 'required'],
            ['user_id', 'integer'],
            ['type', 'integer'],
            ['type', 'in', 'range' => TokenType::values()],
        ];
    }

    /**
     * @return ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne($this->module->modelMap['User'], ['id' => 'user_id']);
    }

    /**
     * @return string The token URL for the specific token type.
     * @throws \RuntimeException If the token type is invalid.
     */
    public function getUrl(): string
    {
        $tokenType = $this->resolveTokenType();
        if ($tokenType === null) {
            throw new \RuntimeException('Unknown token type: ' . var_export($this->type, true));
        }

        $route = match ($tokenType) {
            TokenType::CONFIRMATION => '/user/registration/confirm',
            TokenType::RECOVERY => '/user/recovery/reset',
            TokenType::CONFIRM_NEW_EMAIL, TokenType::CONFIRM_OLD_EMAIL => '/user/settings/confirm',
        };

        return Url::toRoute([$route, 'id' => $this->user_id, 'code' => $this->code], true);
    }

    /**
     * @return bool Whether token has expired.
     */
    public function getIsExpired(): bool
    {
        $tokenType = $this->resolveTokenType();
        if ($tokenType === null) {
            Yii::warning("Checking expiration for unknown token type: " . var_export($this->type, true) . " for user {$this->user_id}", __METHOD__);
            return true;
        }

        $expirationTime = match ($tokenType) {
            TokenType::CONFIRMATION, TokenType::CONFIRM_NEW_EMAIL, TokenType::CONFIRM_OLD_EMAIL => $this->module->confirmWithin,
            TokenType::RECOVERY => $this->module->recoverWithin,
        };

        return $expirationTime === null
            ? true
            : ($this->created_at + $expirationTime) < time();
    }

    public function beforeValidate()
    {
        if ($this->type instanceof TokenType) {
            $this->type = $this->type->value;
        }

        return parent::beforeValidate();
    }

    /** @inheritdoc */
    public function beforeSave($insert)
    {
        if ($this->type === null && $insert) {
            Yii::error("Attempting to save a token with null type for user {$this->user_id}", __METHOD__);
            return false;
        }

        if ($this->type instanceof TokenType) {
            $this->type = $this->type->value;
        } elseif (!is_int($this->type) && $this->type !== null) {
            Yii::error("Token type is not an integer before save: " . gettype($this->type) . " with value " . var_export($this->type, true) . " for user {$this->user_id}", __METHOD__);
            return false;
        }

        if ($insert) {
            if ($this->type !== null) {
                static::deleteAll(['user_id' => $this->user_id, 'type' => $this->type]);
            }
            $this->setAttribute('created_at', time());
            $this->setAttribute('code', Yii::$app->security->generateRandomString());
        }

        return parent::beforeSave($insert);
    }

    /** @inheritdoc */
    public static function tableName()
    {
        return '{{%token}}';
    }

    /** @inheritdoc */
    public static function primaryKey()
    {
        return ['user_id', 'code', 'type'];
    }

    public function afterFind()
    {
        parent::afterFind();
        if (is_int($this->type)) {
            $tokenType = TokenType::tryFrom($this->type);
            if ($tokenType !== null) {
                $this->type = $tokenType;
            }
        }
    }

    private function resolveTokenType(): ?TokenType
    {
        if ($this->type instanceof TokenType) {
            return $this->type;
        }

        if (is_int($this->type)) {
            return TokenType::tryFrom($this->type);
        }

        return null;
    }
}
