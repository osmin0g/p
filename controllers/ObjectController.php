<?php
require_once "BaseBookTwigController.php";

class ObjectController extends BaseBookTwigController  {
    public $template = "__object.twig"; 
    public $title = "Книга";

    public function getContext(): array
    {
        $context = parent::getContext();
        $context['params'] = $this->params;

        $show = $_GET['show'] ?? 'overview';
        $context['show_mode'] = $show;
        
        $query = $this->pdo->prepare("
            SELECT b.*, a.name as author_name 
            FROM books b 
            LEFT JOIN authors a ON b.author = a.id
            WHERE b.id = :my_id
        ");
        $query->bindValue("my_id", $this->params['id']);
        $query->execute();
        
        $data = $query->fetch();
        
        $context['image'] = $data['image'] ?? '';
        $context['description'] = $data['info'] ?? '';
        $context['title'] = $data['title'] ?? '';
        $context['author'] = $data['author_name'] ?? '';

        return $context;
    }
}