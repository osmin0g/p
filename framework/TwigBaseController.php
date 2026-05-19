<?php
require_once "BaseController.php"; 

class TwigBaseController extends BaseController {
    public $title = ""; 
    public $template = ""; 
    protected \Twig\Environment $twig;

    public function setTwig($twig) {
        $this->twig = $twig;
    }
    
    public function getContext(): array {
        $context = parent::getContext(); 
        $context['title'] = $this->title; 
        $context['history'] = array_reverse($_SESSION['history'] ?? []);
        
        return $context;
    }
    
    public function get(array $context) {
        echo $this->twig->render($this->template, $context);
    }
}