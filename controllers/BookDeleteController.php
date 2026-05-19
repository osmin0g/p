<?php
require_once "BaseBookTwigController.php";

class BookDeleteController extends BaseBookTwigController {
    public function post(array $context)
    {
        $id = $this->params['id'];

        $sql = "DELETE FROM books WHERE id = :id";
        
        $query = $this->pdo->prepare($sql);
        $query->bindValue(":id", $id);
        $query->execute();

        header("Location: /search");
        exit;
    }
}