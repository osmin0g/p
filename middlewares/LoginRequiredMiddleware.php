<?php

class LoginRequiredMiddleware extends BaseMiddleware {
    public function apply(BaseController $controller, array $context)
    {
        if (!isset($_SESSION['is_logged']) || $_SESSION['is_logged'] !== true) {
            header("Location: /login");
            exit;
        }
        
        return $controller;
    }
}