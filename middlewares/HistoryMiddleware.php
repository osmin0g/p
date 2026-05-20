<?php

class HistoryMiddleware extends BaseMiddleware {
    public function apply(BaseController $controller, array $context) {
        
        $currentUrl = $_SERVER['REQUEST_URI'];
        
        if (strpos($currentUrl, '/set-welcome') !== false) {
            return $controller;
        }
        
        if (!isset($_SESSION['history'])) {
            $_SESSION['history'] = [];
        }
        
        $lastItem = !empty($_SESSION['history']) ? end($_SESSION['history']) : null;
        if (!$lastItem || $lastItem != $currentUrl) {
            $_SESSION['history'][] = $currentUrl;
        }
        
        if (count($_SESSION['history']) > 10) {
            $_SESSION['history'] = array_slice($_SESSION['history'], -10);
        }
        
        return $controller;
    }
}