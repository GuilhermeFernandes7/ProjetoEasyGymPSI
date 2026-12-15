<?php

declare(strict_types=1);

namespace backend\modules\api\controllers;

use backend\modules\api\components\ApiAuth;
use common\models\User;
use Yii;
use yii\rest\ActiveController;
use yii\web\ForbiddenHttpException;

class BaseController extends ActiveController
{
    public ?User $user = null;

    /**
     * Mapa "id da acao" => "permissao RBAC". Cada controlador preenche o seu.
     * Uma acao que nao esteja aqui e negada.
     *
     * @var array<string, string>
     */
    protected array $permissoes = [];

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

    public function checkAccess($action, $model = null, $params = []): void
    {
        $permissao = $this->permissoes[$action] ?? null;

        if ($permissao === null) {
            throw new ForbiddenHttpException('Acao sem permissao definida.');
        }

        if ($model !== null) {
            $params['model'] = $model;
        }

        if (!Yii::$app->user->can($permissao, $params)) {
            throw new ForbiddenHttpException('Nao tens permissao para esta acao.');
        }
    }

    protected function perfilId(): int
    {
        $perfil = $this->user?->perfil;

        if ($perfil === null) {
            throw new ForbiddenHttpException('Este utilizador nao tem perfil.');
        }

        return (int) $perfil->perfil_id;
    }
}