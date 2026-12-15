<?php

declare(strict_types=1);

namespace backend\modules\api\controllers;

use backend\modules\api\components\ApiAuth;
use common\models\User;
use frontend\models\RegistrationForm;
use Yii;
use yii\rest\Controller;
use yii\web\BadRequestHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\ServerErrorHttpException;
use yii\web\UnauthorizedHttpException;

class UserController extends Controller
{
    public function behaviors(): array
    {
        $behaviors = parent::behaviors();
        $behaviors['authenticator'] = ApiAuth::authenticator(['login', 'register']);

        return $behaviors;
    }

    protected function verbs(): array
    {
        return [
            'login' => ['POST'],
            'register' => ['POST'],
            'logout' => ['POST'],
            'me' => ['GET'],
        ];
    }

    public function actionLogin(): array
    {
        $request = Yii::$app->request;
        $username = (string) $request->post('username', '');
        $password = (string) $request->post('password', '');

        if ($username === '' || $password === '') {
            throw new BadRequestHttpException('Indica o username e a password.');
        }

        $user = User::findOne(['username' => $username]);

        if ($user === null || !$user->validatePassword($password)) {
            throw new UnauthorizedHttpException('Credenciais invalidas.');
        }

        if ($user->status !== User::STATUS_ACTIVE) {
            throw new ForbiddenHttpException('A conta ainda nao esta ativa.');
        }
        // a app e so para clientes: admin e PT usam o back-office
        if (!Yii::$app->authManager->checkAccess($user->id, 'cliente')) {
            throw new ForbiddenHttpException('A app e so para clientes. Usa o back-office.');
        }

        return [
            'token' => $user->auth_key,
            'user' => $this->userData($user),
        ];
    }

    public function actionRegister()
    {
        $model = new RegistrationForm();
        $model->role = 'cliente';
        $model->load(Yii::$app->request->post(), '');

        if (!$model->register()) {
            if ($model->hasErrors()) {
                return $model;
            }

            throw new ServerErrorHttpException('Nao foi possivel concluir o registo.');
        }

        Yii::$app->response->setStatusCode(201);

        return ['message' => 'Pre-registo recebido. A conta fica ativa depois de aprovada pela equipa.'];
    }

    public function actionMe(): array
    {
        /** @var User $user */
        $user = Yii::$app->user->identity;

        return $this->userData($user);
    }

    public function actionLogout(): array
    {
        /** @var User $user */
        $user = Yii::$app->user->identity;
        $user->generateAuthKey();
        $user->save(false, ['auth_key', 'updated_at']);

        return ['message' => 'Sessao terminada. O token deixou de ser valido.'];
    }

    private function userData(User $user): array
    {
        return [
            'id' => $user->id,
            'username' => $user->username,
            'email' => $user->email,
            'status' => $user->status,
            'role' => $user->getRoleName(),
            'perfil' => $user->perfil?->toArray(),
        ];
    }
}