<?php

/**
 * Interface para o sistema de Templates.
 * Define um contrato para como os dados são passados para a view e como ela é renderizada.
 */
interface ITemplate {

    /**
     * Define uma variável que estará disponível na view.
     * @param string $name O nome da variável.
     * @param mixed $value O valor da variável.
     */
    public function setVariable($name, $value);

    /**
     * Renderiza a view, juntando o layout (header/footer) com o conteúdo específico.
     * @param string $viewFile O caminho para o arquivo da view (o "conteúdo").
     */
    public function render($viewFile);

}
?>