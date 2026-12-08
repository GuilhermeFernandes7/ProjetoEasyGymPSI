<?php

use yii\db\Migration;

class m261206_153655_reserva_aula_usa_sessao extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function up()
    {
        $this->dropForeignKey('fk_reserva_aula', 'reserva_aula');
        $this->dropIndex('idx_reserva_aula', 'reserva_aula');
        $this->dropColumn('reserva_aula', 'aula_id');

        $this->addColumn('reserva_aula', 'sessao_id', $this->integer()->notNull()->after('reserva_id'));
        $this->createIndex('uk_reserva_sessao_perfil', 'reserva_aula', ['sessao_id', 'perfil_id'], true);
        $this->addForeignKey('fk_reserva_sessao', 'reserva_aula', 'sessao_id', 'sessao_aula', 'sessao_id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */

        public function down()
    {
        $this->dropForeignKey('fk_reserva_sessao', 'reserva_aula');
        $this->dropIndex('uk_reserva_sessao_perfil', 'reserva_aula');
        $this->dropColumn('reserva_aula', 'sessao_id');

        $this->addColumn('reserva_aula', 'aula_id', $this->integer()->notNull()->after('reserva_id'));
        $this->createIndex('idx_reserva_aula', 'reserva_aula', 'aula_id');
        $this->addForeignKey('fk_reserva_aula', 'reserva_aula', 'aula_id', 'aula', 'aula_id', 'CASCADE', 'CASCADE');
    }


    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261206_153655_reserva_aula_usa_sessao cannot be reverted.\n";

        return false;
    }
    */
}
