<?php
require_once "BaseBookTwigController.php";

class MainController extends BaseBookTwigController {
    public $template = "main.twig";
    public $title = "Главная";

    public function getContext(): array
    {
        $context = parent::getContext();
        
        $author_id = $this->getParams['author'] ?? '';
        $context['current_author_id'] = $author_id ?: 'все';
        
        if (empty($author_id)) {
            $query = $this->pdo->query("
                SELECT b.*, a.name as author_name 
                FROM books b 
                LEFT JOIN authors a ON b.author = a.id
            ");
        } else {
            $query = $this->pdo->prepare("
                SELECT b.*, a.name as author_name 
                FROM books b 
                LEFT JOIN authors a ON b.author = a.id
                WHERE b.author = :author_id
            ");
            $query->bindValue(":author_id", $author_id);
            $query->execute();
        }
        
        $context['books'] = $query->fetchAll();

        return $context;
    }
}