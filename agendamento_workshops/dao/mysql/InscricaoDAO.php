<?php

/**
 * Implementação do DAO de Inscrição para o banco de dados MySQL.
 */
class InscricaoDAO implements IInscricaoDAO {

    public function findByWorkshopId($workshopId) {
        $inscricoes = [];
        try {
            $conexao = MysqlFactory::getConexao();
            // Usamos um INNER JOIN para buscar dados da tabela usuarios junto com as inscrições.
            $sql = "SELECT 
            i.id AS inscricao_id, 
            i.usuario_id, 
            i.workshop_id, 
            u.nome, 
            u.email 
        FROM inscricoes i
        INNER JOIN usuarios u ON i.usuario_id = u.id
        WHERE i.workshop_id = :workshopId";

            $stmt = $conexao->prepare($sql);
            $stmt->bindValue(':workshopId', $workshopId, PDO::PARAM_INT);
            $stmt->execute();
            $inscricoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Logar ou tratar o erro
        }
        return $inscricoes;
    }

    public function subscribe($usuarioId, $workshopId) {
        try {
            $conexao = MysqlFactory::getConexao();
            $sql = "INSERT INTO inscricoes (usuario_id, workshop_id) VALUES (:usuarioId, :workshopId)";
            $stmt = $conexao->prepare($sql);
            $stmt->bindValue(':usuarioId', $usuarioId, PDO::PARAM_INT);
            $stmt->bindValue(':workshopId', $workshopId, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function unsubscribe($usuarioId, $workshopId) {
        try {
            $conexao = MysqlFactory::getConexao();
            $sql = "DELETE FROM inscricoes WHERE usuario_id = :usuarioId AND workshop_id = :workshopId";
            $stmt = $conexao->prepare($sql);
            $stmt->bindValue(':usuarioId', $usuarioId, PDO::PARAM_INT);
            $stmt->bindValue(':workshopId', $workshopId, PDO::PARAM_INT);
            
            // Apenas executa e retorna true em caso de sucesso
            return $stmt->execute();
            
        } catch (PDOException $e) {
            // Em caso de erro, retorna false
            return false;
        }
    }

    public function isSubscribed($usuarioId, $workshopId) {
        try {
            $conexao = MysqlFactory::getConexao();
            $sql = "SELECT COUNT(*) FROM inscricoes WHERE usuario_id = :usuarioId AND workshop_id = :workshopId";
            $stmt = $conexao->prepare($sql);
            $stmt->bindValue(':usuarioId', $usuarioId, PDO::PARAM_INT);
            $stmt->bindValue(':workshopId', $workshopId, PDO::PARAM_INT);
            $stmt->execute();
            // fetchColumn() retorna o valor da primeira coluna da primeira linha.
            // Se o resultado (COUNT) for maior que 0, significa que ele está inscrito.
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function delete($id) {
        try {
            $conexao = MysqlSingleton::getInstance();

            // SQL para deletar, usando um placeholder para o ID
            $sql = "DELETE FROM inscricoes WHERE id = :id";
            $stmt = $conexao->prepare($sql);

            // Associa o ID ao placeholder
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);

            // Executa a exclusão
            return $stmt->execute();

        } catch (PDOException $e) {
            return false;
        }
    }
}
?>