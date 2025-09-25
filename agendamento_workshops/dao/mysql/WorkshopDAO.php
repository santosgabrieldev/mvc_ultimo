<?php
//Leitor de workshops
// Precisamos incluir a nossa classe de conexão com o banco
require_once 'generic/MysqlSingleton.php';

class WorkshopDAO implements IWorkshopDAO {

    /**
     * Método responsável por buscar todos os workshops no banco de dados.
     */
    public function getAll() {
        // Prepara um array para receber os resultados
        $workshops = array();

        // Bloco try-catch para tratamento de erros
        try {
            // Pega a única instância da conexão PDO
            $conexao = MysqlSingleton::getInstance();

            // Prepara a consulta SQL
            $sql = "SELECT * FROM db_workshops.workshops";
            $stmt = $conexao->prepare($sql);

            // Executa a consulta
            $stmt->execute();

            // Pega todos os resultados como um array associativo
            $workshops = $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            // Em caso de erro, exibe a mensagem
            echo "Erro ao buscar workshops: " . $e->getMessage();
        }
        // Retorna o array com os workshops
        return $workshops;
    }

    /**
     * Insere um novo workshop no banco de dados.
     * @param array $dados Os dados do formulário.
     * @return bool True se sucesso, false se falha.
     */
    public function insert($dados) {
        try {
            $conexao = MysqlSingleton::getInstance();

            // SQL com placeholders para segurança
            $sql = "INSERT INTO workshops (titulo, descricao, data) VALUES (:titulo, :descricao, :data)";
            $stmt = $conexao->prepare($sql);

            // Associa os dados do formulário aos placeholders
            $stmt->bindValue(':titulo', $dados['titulo']);
            $stmt->bindValue(':descricao', $dados['descricao']);
            $stmt->bindValue(':data', $dados['data']);

            // Executa a inserção
            return $stmt->execute();

        } catch (PDOException $e) {
            // Em caso de erro, podemos registrar ou apenas retornar false
            return false;
        }
    }

    /**
     * Exclui um workshop do banco de dados com base no ID.
     * @param int $id O ID do workshop a ser excluído.
     * @return bool True se sucesso, false se falha.
     */
    public function delete($id) {
        try {
            $conexao = MysqlSingleton::getInstance();

            // SQL para deletar, usando um placeholder para o ID
            $sql = "DELETE FROM workshops WHERE id = :id";
            $stmt = $conexao->prepare($sql);

            // Associa o ID ao placeholder
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);

            // Executa a exclusão
            return $stmt->execute();

        } catch (PDOException $e) {
            return false;
        }
    }
    /**
     * Busca um workshop específico pelo seu ID.
     * @param int $id O ID do workshop.
     * @return array|false Os dados do workshop ou false se não encontrado.
     */
    public function getById($id) {
        try {
            $conexao = MysqlSingleton::getInstance();
            $sql = "SELECT * FROM workshops WHERE id = :id";
            $stmt = $conexao->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            // fetch() busca apenas um resultado.
            return $stmt->fetch(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Atualiza os dados de um workshop existente no banco de dados.
     * @param array $dados Os novos dados do workshop, incluindo o ID.
     * @return bool True se sucesso, false se falha.
     */
    public function update($dados) {
        try {
            $conexao = MysqlSingleton::getInstance();

            // SQL para atualizar, usando placeholders
            $sql = "UPDATE workshops SET titulo = :titulo, descricao = :descricao, data = :data WHERE id = :id";
            $stmt = $conexao->prepare($sql);

            // Associa os dados aos placeholders
            $stmt->bindValue(':titulo', $dados['titulo']);
            $stmt->bindValue(':descricao', $dados['descricao']);
            $stmt->bindValue(':data', $dados['data']);
            $stmt->bindValue(':id', $dados['id'], PDO::PARAM_INT); // O ID que veio do campo hidden

            // Executa a atualização
            return $stmt->execute();

        } catch (PDOException $e) {
            // Você pode logar o erro $e->getMessage() se quiser
            return false;
        }
    }
}
?>