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

namespace AlexeiKaDev\Yii2User;

use AlexeiKaDev\Yii2User\models\Account;
use AlexeiKaDev\Yii2User\models\enums\TokenType;
use AlexeiKaDev\Yii2User\models\Profile;
use AlexeiKaDev\Yii2User\models\query\AccountQuery;
use AlexeiKaDev\Yii2User\models\Token;
use AlexeiKaDev\Yii2User\models\User;
use yii\base\BaseObject;
use yii\base\InvalidConfigException;
use yii\db\ActiveQuery;

/**
 * Finder provides some useful methods for finding active record models.
 *
 * @author Dmitry Erofeev <dmeroff@gmail.com>
 */
class Finder extends BaseObject
{
    protected ?ActiveQuery $userQuery = null;

    protected ?ActiveQuery $tokenQuery = null;

    protected ?AccountQuery $accountQuery = null;

    protected ?ActiveQuery $profileQuery = null;

    /**
     * @return ActiveQuery
     */
    public function getUserQuery(): ActiveQuery
    {
        if ($this->userQuery === null) {
            throw new InvalidConfigException('Finder::$userQuery must be configured.');
        }

        return $this->userQuery;
    }

    /**
     * @return ActiveQuery
     */
    public function getTokenQuery(): ActiveQuery
    {
        if ($this->tokenQuery === null) {
            throw new InvalidConfigException('Finder::$tokenQuery must be configured.');
        }

        return $this->tokenQuery;
    }

    /**
     * @return AccountQuery
     */
    public function getAccountQuery(): AccountQuery
    {
        if ($this->accountQuery === null) {
            throw new InvalidConfigException('Finder::$accountQuery must be configured.');
        }

        return $this->accountQuery;
    }

    /**
     * @return ActiveQuery
     */
    public function getProfileQuery(): ActiveQuery
    {
        if ($this->profileQuery === null) {
            throw new InvalidConfigException('Finder::$profileQuery must be configured.');
        }

        return $this->profileQuery;
    }

    /** @param AccountQuery $accountQuery */
    public function setAccountQuery(AccountQuery $accountQuery): void
    {
        $this->accountQuery = $accountQuery;
    }

    /** @param ActiveQuery $userQuery */
    public function setUserQuery(ActiveQuery $userQuery): void
    {
        $this->userQuery = $userQuery;
    }

    /** @param ActiveQuery $tokenQuery */
    public function setTokenQuery(ActiveQuery $tokenQuery): void
    {
        $this->tokenQuery = $tokenQuery;
    }

    /** @param ActiveQuery $profileQuery */
    public function setProfileQuery(ActiveQuery $profileQuery): void
    {
        $this->profileQuery = $profileQuery;
    }

    /**
     * Finds a user by the given id.
     *
     * @param int $id User id to be used on search.
     *
     * @return User|null
     */
    public function findUserById(int $id): ?User
    {
        return $this->findUser(['id' => $id])->one();
    }

    /**
     * Finds a user by the given username.
     *
     * @param string $username Username to be used on search.
     *
     * @return User|null
     */
    public function findUserByUsername(string $username): ?User
    {
        return $this->findUser(['username' => $username])->one();
    }

    /**
     * Finds a user by the given email.
     *
     * @param string $email Email to be used on search.
     *
     * @return User|null
     */
    public function findUserByEmail(string $email): ?User
    {
        return $this->findUser(['email' => $email])->one();
    }

    /**
     * Finds a user by the given username or email.
     *
     * @param string $usernameOrEmail Username or email to be used on search.
     *
     * @return User|null
     */
    public function findUserByUsernameOrEmail(string $usernameOrEmail): ?User
    {
        if (filter_var($usernameOrEmail, FILTER_VALIDATE_EMAIL)) {
            return $this->findUserByEmail($usernameOrEmail);
        }

        return $this->findUserByUsername($usernameOrEmail);
    }

    /**
     * Finds a user by the given condition.
     *
     * @param mixed $condition Condition to be used on search.
     *
     * @return ActiveQuery
     */
    public function findUser($condition): ActiveQuery
    {
        return $this->getUserQuery()->where($condition);
    }

    /**
     * @return AccountQuery
     */
    public function findAccount(): AccountQuery
    {
        return $this->getAccountQuery();
    }

    /**
     * Finds an account by id.
     *
     * @param int $id
     *
     * @return Account|null
     */
    public function findAccountById(int $id): ?Account
    {
        return $this->getAccountQuery()->where(['id' => $id])->one();
    }

    /**
     * Finds a token by user id and code.
     *
     * @param mixed $condition
     *
     * @return ActiveQuery
     */
    public function findToken($condition): ActiveQuery
    {
        if (is_array($condition) && array_key_exists('type', $condition)) {
            $condition['type'] = $this->normalizeTokenTypeCondition($condition['type']);
        }

        return $this->getTokenQuery()->where($condition);
    }

    /**
     * Finds a token by params.
     *
     * @param integer $userId
     * @param string  $code
     * @param integer|TokenType $type
     *
     * @return Token|null
     */
    public function findTokenByParams(int $userId, string $code, TokenType|int $type): ?Token
    {
        $type = $this->normalizeTokenTypeCondition($type);

        return $this->findToken([
            'user_id' => $userId,
            'code' => $code,
            'type' => $type,
        ])->one();
    }

    /**
     * Finds a profile by user id.
     *
     * @param int $id
     *
     * @return Profile|null
     */
    public function findProfileById(int $id): ?Profile
    {
        return $this->findProfile(['user_id' => $id])->one();
    }

    /**
     * Finds a profile.
     *
     * @param mixed $condition
     *
     * @return ActiveQuery
     */
    public function findProfile($condition): ActiveQuery
    {
        return $this->getProfileQuery()->where($condition);
    }

    private function normalizeTokenTypeCondition(TokenType|int|array $type): int|array
    {
        if ($type instanceof TokenType) {
            return $type->value;
        }

        if (is_array($type)) {
            return array_map(fn($item) => $item instanceof TokenType ? $item->value : $item, $type);
        }

        return $type;
    }
}
