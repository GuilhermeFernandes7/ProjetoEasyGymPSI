<?php

declare(strict_types=1);

namespace backend\modules\api\controllers;

use common\models\SessaoAula;
use yii\web\NotFoundHttpException;

class SessaoAulaController extends BaseController
{
    public $modelClass = 'common\models\SessaoAula';

    protected array $permissoes = [
        'index' => 'verSessao',
        'view' => 'verSessao',
        'create' => 'criarSessao',
        'update' => 'editarSessao',
        'delete' => 'apagarSessao',
        'reservas' => 'verTodasReservas',
        'vagas' => 'verSessao',
    ];

    public function actionReservas($id)
    {
        $this->checkAccess('reservas');

        return $this->findSessao($id)->getReservaAulas()->all();
    }

    public function actionVagas($id)
    {
        $this->checkAccess('vagas');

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