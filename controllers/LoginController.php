<?php
require_once "BaseBookTwigController.php";

class LoginController extends BaseBookTwigController {
    public $template = "login.twig";
    public $title = "Вход";

    public function get(array $context)
    {
        if (isset($_SESSION['is_logged']) && $_SESSION['is_logged'] === true) {
            header("Location: /");
            exit;
        }
        parent::get($context);
    }

    public function post(array $context) {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $query = $this->pdo->prepare("SELECT id, password FROM users WHERE username = :username");
        $query->bindValue(":username", $username);
        $query->execute();
        $user = $query->fetch();

        if ($user && $password === $user['password']) {
            $_SESSION['is_logged'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $username;
            header("Location: /");
            exit;
        } else {
            $context['error'] = 'Неверное имя пользователя или пароль';
            $this->get($context);
        }
    }
}