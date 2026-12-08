<?php

declare(strict_types=1);

namespace backend\modules\api\controllers;

use common\models\SessaoAula;
use yii\web\NotFoundHttpException;

class SessaoAulaController extends BaseController
{
    public $modelClass = 'common\models\SessaoAula';

    public function actionReservas($id)
    {
        return $this->findSessao($id)->getReservaAulas()->all();
    }

    public function actionVagas($id)
    {
        $sessao = $this->findSessao($id);
        $reservas = (int) $sessao->getReservaAulas()->count();
        $capacidade = (int) $sessao->aula->capacidade;

        return [
            'sessao_id' => $sessao->sessao_id,
            'capacidade' => $capacidade,
            'reservas' => $reservas,
            'vagas' => $capacidade - $reservas,
        ];
    }

    private function findSessao($id): SessaoAula
    {
        $sessao = SessaoAula::findOne($id);

        if ($sessao === null) {
            throw new NotFoundHttpException('Sessao nao existe');
        }

        return $sessao;
    }

}