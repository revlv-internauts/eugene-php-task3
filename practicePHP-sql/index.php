<?php

class Task {
    public $description;

    public $complete = false; 

    public function __construct($description)
    {
        $this->description = $description;
    }

    public function complete() 
    {
        return $this->complete = true;
    }

    public function isComplete() 
    {
    return $this->complete;
    }

}



$tasks = [
    new Task(description: 'Go to the store'),
    new Task(description: 'Finish homework'),
    new Task(description: 'Clean the house')
];





require 'index.view.php';
//require 'function.php';

//dd($tasks);