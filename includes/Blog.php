<?php
require_once 'C:/xampp/htdocs/blog/vendor/Smarty.class.php';
require_once __DIR__ . '/Database.php';

class Blog {
    private $smarty;
    private $db;
    
    public function __construct() {
        $folders = [
            'C:/xampp/htdocs/blog/templates_c',
            'C:/xampp/htdocs/blog/cache',
            'C:/xampp/htdocs/blog/configs'
        ];
        
        foreach ($folders as $folder) {
            if (!file_exists($folder)) {
                mkdir($folder, 0777, true);
            }
        }
        
        $this->smarty = new Smarty();
       
        $this->smarty->setTemplateDir('C:/xampp/htdocs/blog/templates/');
        $this->smarty->setCompileDir('C:/xampp/htdocs/blog/templates_c/');
        $this->smarty->setCacheDir('C:/xampp/htdocs/blog/cache/');
        $this->smarty->setConfigDir('C:/xampp/htdocs/blog/configs/');
        
        $this->db = new Database();
    }
    
    public function getSmarty() {
        return $this->smarty;
    }
    
    public function getDB() {
        return $this->db;
    }
}
?>