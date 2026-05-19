<?php
require_once "BaseBookTwigController.php";

class BookCreateController extends BaseBookTwigController {
    public $template = "book_create.twig";
    public $title = "Добавление книги";

    public function get(array $context)
    {
        parent::get($context);
    }

    public function post(array $context) {
        $title = $_POST['title'];
        $description = $_POST['description'];
        $author_id = $_POST['author_id'];
        $info = $_POST['info'];

        $tmp_name = $_FILES['image']['tmp_name'];
        $name = $_FILES['image']['name'];
        move_uploaded_file($tmp_name, "../public/media/$name");
        $image_url = "/media/$name";

        $sql = <<<EOL
        INSERT INTO books(title, description, author, info, image)
        VALUES(:title, :description, :author_id, :info, :image_url)
        EOL;

        $query = $this->pdo->prepare($sql);
        $query->bindValue("title", $title);
        $query->bindValue("description", $description);
        $query->bindValue("author_id", $author_id);
        $query->bindValue("info", $info);
        $query->bindValue("image_url", $image_url);

        $query->execute();
        
        $context['message'] = 'Вы успешно создали книгу';
        $context['id'] = $this->pdo->lastInsertId();

        $this->get($context);
    }
}