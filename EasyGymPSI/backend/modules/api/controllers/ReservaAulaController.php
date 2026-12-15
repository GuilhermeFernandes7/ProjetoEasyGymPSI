<?php

declare(strict_types=1);

namespace backend\modules\api\controllers;

use common\models\ReservaAula;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\Url;
use yii\web\ServerErrorHttpException;

class ReservaAulaController extends BaseController
{
    public $modelClass = 'common\models\ReservaAula';

    protected array $permissoes = [
        'index' => 'listarReservas',
        'view' => 'verReserva',
        'create' => 'criarReserva',
        'update' => 'editarReserva',
        'delete' => 'apagarReserva',
    ];

    public function actions(): array
    {
        $actions = parent::actions();

        unset($actions['create']);
        $actions['index']['prepareDataProvider'] = [$this, 'prepareDataProvider'];

        return $actions;
    }

    public function prepareDataProvider(): ActiveDataProvider
    {
        $query = ReservaAula::find();

        if (!Yii::$app->user->can('verTodasReservas')) {
            $query->andWhere(['perfil_id' => $this->perfilId()]);
        }

        return new ActiveDataProvider(['query' => $query]);
    }

    public function actionCreate()
    {
        $this->checkAccess('create');

        $model = new ReservaAula();
        $model->load(Yii::$app->request->getBodyParams(), '');

        if (!Yii::$app->user->can('verTodasReservas')) {
            $model->perfil_id = $this->perfilId();
        }

        if ($model->save()) {
            $response = Yii::$app->getResponse();
            $response->setStatusCode(201);
            $response->getHeaders()->set('Location', Url::to(['view', 'id' => $model->reserva_id], true));
        } elseif (!$model->hasErrors()) {
            throw new ServerErrorHttpException('Nao foi possivel criar a reserva.');
        }

        return $model;
    }
}