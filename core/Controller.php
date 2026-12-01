
<?php

class Controller
{
    public $session;
    public $load;

    public function __construct()
    {
        $this->session = new Session();

        $this->load = new class {

            public function view($viewName, $data = [])
            {
                extract($data);

                include './view/' . $viewName . '.php';
            }

            public function model($modelName)
            {
                require_once './model/' . $modelName . '.php';

                return new $modelName();
            }
        };
    }
}
