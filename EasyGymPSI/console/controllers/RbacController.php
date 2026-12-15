<?php

declare(strict_types=1);

namespace console\controllers;

use common\models\User;
use common\rbac\ReservaPropriaRule;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;

class RbacController extends Controller
{
    public function actionInit(): int
    {
        $auth = Yii::$app->authManager;

        // guarda quem tem cada role, pela API, para repor no fim
        $assignments = [];
        foreach ($auth->getRoles() as $role) {
            $assignments[$role->name] = $auth->getUserIdsByRole($role->name);
        }

        $auth->removeAll();

        $descriptions = [
            'loginBackend' => 'Entrar no back-office',
            'verAreaCliente' => 'Ver a area do cliente (front-office)',
            'verSocio' => 'Ver socios',
            'criarSocio' => 'Criar socios',
            'editarSocio' => 'Editar socios',
            'apagarSocio' => 'Apagar socios',
            'verTreino' => 'Ver treinos',
            'criarTreino' => 'Criar treinos',
            'editarTreino' => 'Editar treinos',
            'apagarTreino' => 'Apagar treinos',
            'verUtilizador' => 'Ver utilizadores',
            'criarUtilizador' => 'Criar utilizadores',
            'editarUtilizador' => 'Editar utilizadores',
            'apagarUtilizador' => 'Apagar utilizadores',
            // API: aulas
            'verAula' => 'Ver aulas',
            'criarAula' => 'Criar aulas',
            'editarAula' => 'Editar aulas',
            'apagarAula' => 'Apagar aulas',
            // API: sessoes de aula
            'verSessao' => 'Ver sessoes de aula',
            'criarSessao' => 'Criar sessoes de aula',
            'editarSessao' => 'Editar sessoes de aula',
            'apagarSessao' => 'Apagar sessoes de aula',
            // API: reservas
            'listarReservas' => 'Listar reservas (o cliente so ve as suas)',
            'verTodasReservas' => 'Ver as reservas de todos os clientes',
            'verReserva' => 'Ver uma reserva',
            'criarReserva' => 'Criar reservas',
            'editarReserva' => 'Editar reservas',
            'apagarReserva' => 'Apagar uma reserva',
        ];

        $permissions = [];
        foreach ($descriptions as $name => $description) {
            $permission = $auth->createPermission($name);
            $permission->description = $description;
            $auth->add($permission);
            $permissions[$name] = $permission;
        }

        // regra: a reserva tem de ser do proprio utilizador
        $regraReserva = new ReservaPropriaRule();
        $auth->add($regraReserva);

        $verReservaPropria = $auth->createPermission('verReservaPropria');
        $verReservaPropria->description = 'Ver uma reserva propria';
        $verReservaPropria->ruleName = $regraReserva->name;
        $auth->add($verReservaPropria);
        $auth->addChild($verReservaPropria, $permissions['verReserva']);

        $apagarReservaPropria = $auth->createPermission('apagarReservaPropria');
        $apagarReservaPropria->description = 'Apagar uma reserva propria';
        $apagarReservaPropria->ruleName = $regraReserva->name;
        $auth->add($apagarReservaPropria);
        $auth->addChild($apagarReservaPropria, $permissions['apagarReserva']);

        $cliente = $auth->createRole('cliente');
        $cliente->description = 'Acesso apenas ao front-office (area cliente)';
        $auth->add($cliente);
        $auth->addChild($cliente, $permissions['verAreaCliente']);

        foreach (['verAula', 'verSessao', 'listarReservas', 'criarReserva'] as $name) {
            $auth->addChild($cliente, $permissions[$name]);
        }
        $auth->addChild($cliente, $verReservaPropria);
        $auth->addChild($cliente, $apagarReservaPropria);

        $funcionario = $auth->createRole('funcionario');
        $funcionario->description = 'Funcionario / PT: acesso ao back-office';
        $auth->add($funcionario);

        foreach ([
                     'loginBackend',
                     'verSocio', 'criarSocio', 'editarSocio', 'apagarSocio',
                     'verTreino', 'criarTreino', 'editarTreino', 'apagarTreino',
                     'verAula', 'criarAula', 'editarAula', 'apagarAula',
                     'verSessao', 'criarSessao', 'editarSessao', 'apagarSessao',
                     'listarReservas', 'verTodasReservas', 'verReserva',
                     'criarReserva', 'editarReserva', 'apagarReserva',
                 ] as $name) {
            $auth->addChild($funcionario, $permissions[$name]);
        }

        $admin = $auth->createRole('admin');
        $admin->description = 'Administrador do sistema';
        $auth->add($admin);
        $auth->addChild($admin, $funcionario);
        foreach (['verUtilizador', 'criarUtilizador', 'editarUtilizador', 'apagarUtilizador'] as $name) {
            $auth->addChild($admin, $permissions[$name]);
        }

        foreach ($assignments as $roleName => $userIds) {
            $role = $auth->getRole($roleName);
            if ($role === null) {
                continue;
            }
            foreach ($userIds as $userId) {
                $auth->assign($role, $userId);
            }
        }

        $this->stdout("RBAC inicializado.\n");

        return ExitCode::OK;
    }

    /**
     * Atribuicao dinamica de um role: php yii rbac/assign <username> <role>
     */
    public function actionAssign(string $username, string $roleName): int
    {
        $auth = Yii::$app->authManager;
        $role = $auth->getRole($roleName);
        $user = User::findOne(['username' => $username]);

        if ($role === null || $user === null) {
            $this->stderr("Utilizador ou role nao encontrado.\n");

            return ExitCode::DATAERR;
        }

        if ($auth->getAssignment($roleName, $user->id) === null) {
            $auth->assign($role, $user->id);
        }

        $this->stdout("Role {$roleName} atribuido a {$username}.\n");

        return ExitCode::OK;
    }
}