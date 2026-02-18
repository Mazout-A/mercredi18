<?php
namespace App\Controller;

class LabelsController extends AppController
{
public function index() {

    $labels = $this->Labels->find();

    $this->set(compact('labels'));

}

public function view($id = null) {

    $label = $this->Labels->get($id);

    $this->set(compact('label'));

}

public function add() {
    $label = $this->Labels->newEmptyEntity();

    if ($this->request->is('post')) {

        $label = $this->Labels->patchEntity($label, $this->request->getData());

        if ($this->Labels->save($label)) 

        return $this->redirect(['action' => 'index','action' => 'index']);
        
    }
    $this->set(compact('label'));
}

}