<?php
require_once "BaseBookTwigController.php";

class AuthorCreateController extends BaseBookTwigController {
    public $template = "author_create.twig";
    public $title = "Добавление автора";

    public function get(array $context)
    {
        parent::get($context);
    }

    public function post(array $context) {
        $name = $_POST['name'] ?? '';
        
        if (empty($name)) {
            $context['error'] = 'Имя автора обязательно';
            $this->get($context);
            return;
        }
        
        $image_url = '';
        if (!empty($_FILES['image']['tmp_name']) && !empty($_FILES['image']['name'])) {
            $tmp_name = $_FILES['image']['tmp_name'];
            $name_file = $_FILES['image']['name'];
            move_uploaded_file($tmp_name, "../public/media/$name_file");
            $image_url = "/media/$name_file";
        }

        $sql = "INSERT INTO authors(name, image) VALUES(:name, :image)";
        $query = $this->pdo->prepare($sql);
        $query->bindValue("name", $name);
        $query->bindValue("image", $image_url);
        $query->execute();
        
        $context['message'] = 'Автор успешно создан';
        $context['id'] = $this->pdo->lastInsertId();

        $this->get($context);
    }
}