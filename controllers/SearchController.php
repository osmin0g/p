<?php
require_once "BaseBookTwigController.php";

class SearchController extends BaseBookTwigController {
    public $template = "search.twig";
    public $title = "Поиск книг";

    public function getContext(): array
    {
        $context = parent::getContext();

        $author_id = $_GET['author'] ?? '';
        $title = $_GET['title'] ?? '';
        $description = $_GET['description'] ?? '';

        $context['search_author_id'] = $author_id;
        $context['search_title'] = $title;
        $context['search_description'] = $description;
        $context['results'] = [];

        $sql = "
            SELECT b.*, a.name as author_name 
            FROM books b 
            LEFT JOIN authors a ON b.author = a.id 
            WHERE 1=1
        ";
        
        if (!empty($author_id) && $author_id != 'Все') {
            $sql .= " AND b.author = :author_id";
        }
        if (!empty($title)) {
            $sql .= " AND b.title LIKE CONCAT('%', :title, '%')";
        }
        if (!empty($description)) {
            $sql .= " AND b.info LIKE CONCAT('%', :description, '%')";
        }
        
        $sql .= " ORDER BY b.title";
        
        $query = $this->pdo->prepare($sql);
        
        if (!empty($author_id) && $author_id != 'Все') {
            $query->bindValue("author_id", $author_id);
        }
        if (!empty($title)) {
            $query->bindValue("title", $title);
        }
        if (!empty($description)) {
            $query->bindValue("description", $description);
        }
        
        $query->execute();
        $context['results'] = $query->fetchAll();

        return $context;
    }
}