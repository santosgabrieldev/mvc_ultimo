<?php

class HomeController {

    /**
     * Ação padrão que exibe a página inicial.
     */
    public function index() {
        $template = new WorkshopTemp();
        $template->render('public/home/index.php');
    }
}
?>