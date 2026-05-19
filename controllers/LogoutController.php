<?php
require_once "BaseBookTwigController.php";

class LogoutController extends BaseBookTwigController  {
    public function post(array $context)
    {
        $_SESSION['is_logged'] = false;
        session_destroy();
        header("Location: /login");
        exit;
    }
}