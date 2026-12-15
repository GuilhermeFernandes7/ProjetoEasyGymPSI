<?php

declare(strict_types=1);

namespace common\rbac;

use common\models\PerfilUtilizador;
use common\models\ReservaAula;
use yii\rbac\Rule;

class ReservaPropriaRule extends Rule
{
    public $name = 'reservaPropria';

    public function execute($user, $item, $params): bool
    {
        $reserva = $params['model'] ?? null;

        if (!$reserva instanceof ReservaAula) {
            return false;
        }

        $perfil = PerfilUtilizador::findOne(['user_id' => (int) $user]);

        return $perfil !== null && (int) $reserva->perfil_id === (int) $perfil->perfil_id;
    }
}