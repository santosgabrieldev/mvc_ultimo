<?php

class MysqlSingleton {

    // Guarda a única instância da nossa classe.
    private static $instance = null;

    // Impede que a classe seja instanciada diretamente com "new MysqlSingleton()".
    private function __construct() {}

    // Impede que a instância seja clonada.
    private function __clone() {}

    /**
     * Método estático que retorna a única instância da conexão PDO.
     * É a única forma de obter a conexão com o banco de dados.
     */
    public static function getInstance() {
        // Se ainda não houver uma conexão...
        if (self::$instance === null) {
            // Inclui nosso arquivo de configuração
            require_once('config.php');

            // Tenta criar uma nova conexão PDO.
            try {
                $dsn = 'mysql:host=' . DB_HOST . ';port=3307;dbname=' . DB_NAME;
                self::$instance = new PDO($dsn, DB_USER, DB_PASS);

                // Configura o PDO para lançar exceções em caso de erro.
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                // Se a conexão falhar, exibe uma mensagem de erro e termina o script.
                die("Erro na conexão com o banco de dados: " . $e->getMessage());
            }
        }

        // Retorna a instância da conexão.
        return self::$instance;
    }
}

?>