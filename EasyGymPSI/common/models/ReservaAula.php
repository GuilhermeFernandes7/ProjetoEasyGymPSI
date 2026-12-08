<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "reserva_aula".
 *
 * @property int $reserva_id
 * @property int $sessao_id
 * @property int $perfil_id
 * @property string $data_reserva
 *
 * @property PerfilUtilizador $perfil
 * @property SessaoAula $sessao
 */
class ReservaAula extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'reserva_aula';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['sessao_id', 'perfil_id'], 'required'],
            [['sessao_id', 'perfil_id'], 'integer'],
            [['data_reserva'], 'safe'],
            [['sessao_id', 'perfil_id'], 'unique', 'targetAttribute' => ['sessao_id', 'perfil_id']],
            [['perfil_id'], 'exist', 'skipOnError' => true, 'targetClass' => PerfilUtilizador::class, 'targetAttribute' => ['perfil_id' => 'perfil_id']],
            [['sessao_id'], 'exist', 'skipOnError' => true, 'targetClass' => SessaoAula::class, 'targetAttribute' => ['sessao_id' => 'sessao_id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'reserva_id' => 'Reserva ID',
            'sessao_id' => 'Sessao ID',
            'perfil_id' => 'Perfil ID',
            'data_reserva' => 'Data Reserva',
        ];
    }

    /**
     * Gets query for [[Perfil]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPerfil()
    {
        return $this->hasOne(PerfilUtilizador::class, ['perfil_id' => 'perfil_id']);
    }

    /**
     * Gets query for [[Sessao]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSessao()
    {
        return $this->hasOne(SessaoAula::class, ['sessao_id' => 'sessao_id']);
    }

}
