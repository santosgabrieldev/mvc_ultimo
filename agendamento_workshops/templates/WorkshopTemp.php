<?php

class WorkshopTemp implements ITemplate {

    private $variables = [];

    public function setVariable($name, $value) {
        $this->variables[$name] = $value;
    }

    public function render($viewFile) {
        // A função extract() do PHP é o "truque" aqui.
        // Ela pega um array associativo e cria variáveis com o nome das chaves.
        // Ex: $variables['workshops'] se torna uma variável $workshops
        extract($this->variables);

        // Agora, montamos a página na ordem correta
        require_once 'templates/header.php';
        require_once $viewFile; // Carrega o conteúdo específico (ex: listar.php)
        require_once 'templates/footer.php';
    }
}
?>