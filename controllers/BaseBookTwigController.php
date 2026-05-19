<?php

class BaseBookTwigController extends TwigBaseController {
    public function getContext(): array {
        $context = parent::getContext();
        
        $query = $this->pdo->query("SELECT id, name, image FROM authors ORDER BY name");
        $context['authors'] = $query->fetchAll();

        return $context;
    }
    
    public function get(array $context) {
        echo $this->twig->render($this->template, $context);
    }
}