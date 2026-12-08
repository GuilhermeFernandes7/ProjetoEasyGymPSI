<?php

declare(strict_types=1);

namespace backend\modules\api\controllers;

use common\models\Aula;
use yii\web\NotFoundHttpException;

class AulaController extends BaseController
{
    public $modelClass = 'common\models\Aula';

    public function actionSessoes($id)
    {
        $aula = Aula::findOne($id);

        if ($aula === null) {
            throw new NotFoundHttpException('Aula nao existe');
        }

        return $aula->getSessaoAulas()->all();
    }

    public function actionContagem()
    {
        return ['contagem' => (int) Aula::find()->count()];
    }
}