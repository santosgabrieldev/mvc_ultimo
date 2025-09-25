<?php

/**
 * Interface DAO para a entidade Usuario.
 */
interface IUsuarioDAO {

    public function getAll();

    public function getById($id);

    // Vamos usar o e-mail como um campo único, então é bom ter um método para buscá-lo
    public function getByEmail($email); 

    public function insert(array $dados);

    public function update(array $dados);

    public function delete($id);

}
?>