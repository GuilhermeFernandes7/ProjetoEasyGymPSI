<?php

declare(strict_types=1);

namespace backend\modules\api\components;

use common\models\User;
use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBasicAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;

class ApiAuth
{
    public static function authenticator(array $except = []): array
    {
        return [
            'class' => CompositeAuth::class,
            'except' => $except,
            'authMethods' => [
                ['class' => HttpBasicAuth::class, 'auth' => [self::class, 'basic']],
                HttpBearerAuth::class,
                QueryParamAuth::class,
            ],
        ];
    }

    public static function basic(?string $username, ?string $password): ?User
    {
        if ($username === null || $password === null) {
            return null;
        }

        $user = User::findByUsername($username);

        if ($user !== null && $user->validatePassword($password)) {
            return $user;
        }

        return null;
    }
}