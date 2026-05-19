<?php
abstract class BaseController {
    public PDO $pdo;
    public array $params;
    public array $getParams = [];

    public function setPDO(PDO $pdo) { 
        $this->pdo = $pdo;
    }

    public function setParams(array $params) {
        $this->params = $params;
    }

    public function setGetParams(array $getParams) {
        $this->getParams = $getParams;
    }
    
    public function getContext(): array {
        return ['get_params' => $this->getParams];  
    }
    
    public function process_response() {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params(36000);
            session_start();
        }

        $this->saveToHistory();

        $method = $_SERVER['REQUEST_METHOD'];
        $context = $this->getContext(); 
        if ($method == 'GET') { 
            $this->get($context);
        } else if ($method == 'POST') { 
            $this->post($context);
        }
    }

    public function get(array $context) {} 
    public function post(array $context) {}

    protected function saveToHistory() {
        $currentUrl = $_SERVER['REQUEST_URI'];
        
        if (strpos($currentUrl, '/set-welcome') !== false) {
            return;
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
    }

    protected function getPageTitle() {
        return $this->title ?? 'Страница';
    }
}