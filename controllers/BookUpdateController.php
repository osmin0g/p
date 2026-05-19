<?php
require_once "BaseBookTwigController.php";

class BookUpdateController extends BaseBookTwigController {
    public $template = "book_update.twig";
    public $title = "Редактирование книги";

    public function get(array $context)
    {
        $id = $this->params['id'];
        
        $query = $this->pdo->prepare("
            SELECT b.*, a.name as author_name 
            FROM books b 
            LEFT JOIN authors a ON b.author = a.id 
            WHERE b.id = :id
        ");
        $query->bindValue(":id", $id);
        $query->execute();
        $book = $query->fetch();
        
        if (!$book) {
            header("Location: /404");
            exit;
        }
        
        $context['book'] = $book;
        parent::get($context);
    }

    public function post(array $context) {
        $id = $this->params['id'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $info = $_POST['info'];
        $author_id = $_POST['author_id'];
        
        $image_url = $_POST['current_image'] ?? '';
        
        if (!empty($_FILES['image']['tmp_name']) && !empty($_FILES['image']['name'])) {
            $tmp_name = $_FILES['image']['tmp_name'];
            $name = $_FILES['image']['name'];
            move_uploaded_file($tmp_name, "../public/media/$name");
            $image_url = "/media/$name";
        }

        $sql = <<<EOL
        UPDATE books 
        SET title = :title, 
            image = :image_url, 
            description = :description, 
            info = :info, 
            author = :author_id
        WHERE id = :id
        EOL;

        $query = $this->pdo->prepare($sql);
        $query->bindValue("title", $title);
        $query->bindValue("image_url", $image_url);
        $query->bindValue("description", $description);
        $query->bindValue("info", $info);
        $query->bindValue("author_id", $author_id);
        $query->bindValue("id", $id);

        $query->execute();
        
        $context['message'] = 'Книга успешно обновлена';
        $context['id'] = $id;
        
        $this->get($context);
    }
}