<?php

/**
 * Interface DAO para a entidade Workshop.
 * Define um contrato com os métodos que qualquer DAO de Workshop deve implementar.
 */
interface IWorkshopDAO {

    public function getAll();

    public function getById($id);

    public function insert($dados);

    public function update($dados);

    public function delete($id);

}
?>