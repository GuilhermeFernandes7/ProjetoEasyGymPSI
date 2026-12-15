<?php

declare(strict_types=1);

namespace backend\modules\api\controllers;

use common\models\Aula;
use yii\web\NotFoundHttpException;

class AulaController extends BaseController
{
    public $modelClass = 'common\models\Aula';

    protected array $permissoes = [
        'index' => 'verAula',
        'view' => 'verAula',
        'create' => 'criarAula',
        'update' => 'editarAula',
        'delete' => 'apagarAula',
        'sessoes' => 'verSessao',
        'contagem' => 'verAula',
    ];

    public function actionSessoes($id)
    {
        $this->checkAccess('sessoes');

        $aula = Aula::findOne($id);

        if ($aula === null) {
            throw new NotFoundHttpException('Aula nao existe');
        }

        return $aula->getSessaoAulas()->all();
    }

    public function actionContagem()
    {
        $this->checkAccess('contagem');

        return ['contagem' => (int) Aula::find()->count()];
    }
}