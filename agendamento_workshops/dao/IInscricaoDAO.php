<?php

/**
 * Interface DAO para a entidade Inscrição.
 * Define o contrato para manipulação de dados de inscrições.
 */
interface IInscricaoDAO {

    /**
     * Busca todas as inscrições de um workshop específico.
     * Idealmente, retornaria os dados do usuário junto com a inscrição.
     * @param int $workshopId O ID do workshop.
     * @return array Uma lista de inscrições.
     */
    public function findByWorkshopId($workshopId);

    /**
     * Inscreve um usuário em um workshop.
     * @param int $usuarioId O ID do usuário.
     * @param int $workshopId O ID do workshop.
     * @return bool True em caso de sucesso, false caso contrário.
     */
    public function subscribe($usuarioId, $workshopId);

    /**
     * Cancela a inscrição de um usuário em um workshop.
     * @param int $usuarioId O ID do usuário.
     * @param int $workshopId O ID do workshop.
     * @return bool True em caso de sucesso, false caso contrário.
     */
    public function unsubscribe($usuarioId, $workshopId);

    /**
     * Verifica se um usuário já está inscrito em um workshop.
     * @param int $usuarioId O ID do usuário.
     * @param int $workshopId O ID do workshop.
     * @return bool True se já estiver inscrito, false caso contrário.
     */
    public function isSubscribed($usuarioId, $workshopId);

}
?>