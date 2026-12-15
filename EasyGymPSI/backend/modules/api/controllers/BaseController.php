<?php

declare(strict_types=1);

namespace backend\modules\api\controllers;

use backend\modules\api\components\ApiAuth;
use common\models\User;
use Yii;
use yii\rest\ActiveController;

class BaseController extends ActiveController
{
    public ?User $user = null;

    public function behaviors(): array
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = ApiAuth::authenticator();

        return $behaviors;
    }

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        $this->user = Yii::$app->user->identity;

        return true;
    }
}