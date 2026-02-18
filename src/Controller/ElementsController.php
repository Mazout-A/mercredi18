<?php 
namespace App\Controller;

class ElementsController extends AppController {

    public function index() {

        $elements = $this->Elements->find();

        $this->set(compact('elements'));

    }
    public function profil($id = null) {

        $element = $this->Elements->get($id);

        $this->set(compact('element'));
        
    }
}