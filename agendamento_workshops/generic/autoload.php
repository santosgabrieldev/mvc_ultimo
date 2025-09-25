<?php

/**
 * Autoloader de Classes - PSR-4 "like"
 * Esta função é chamada automaticamente pelo PHP sempre que ele tenta
 * usar uma classe que ainda não foi carregada.
 */
spl_autoload_register(function ($className) {

    // Mapeamento de namespaces/pastas principais
    $paths = [
        'controller',
        'service',
        'dao',
        'dao/mysql',
        'templates',
        'generic'
    ];

    // Converte o nome da classe para um caminho de arquivo
    // Ex: WorkshopController => WorkshopController.php
    $file = $className . '.php';

    // Procura o arquivo nas pastas mapeadas
    foreach ($paths as $path) {
        $fullPath = __DIR__ . '/../' . $path . '/' . $file;
        if (file_exists($fullPath)) {
            require_once $fullPath;
            return; // Para a busca assim que encontrar o arquivo
        }
    }

    // Caso especial para as Interfaces
    // Ex: IWorkshopDAO => dao/IWorkshopDAO.php
    $interfaceFile = 'I' . $className . '.php';
    $fullPathInterface = __DIR__ . '/../dao/' . $interfaceFile;
    if(file_exists($fullPathInterface)) {
        require_once $fullPathInterface;
        return;
    }

    $interfaceFile = 'I' . $className . '.php';
    $fullPathInterface = __DIR__ . '/../template/' . $interfaceFile;
    if(file_exists($fullPathInterface)) {
        require_once $fullPathInterface;
        return;
    }
});