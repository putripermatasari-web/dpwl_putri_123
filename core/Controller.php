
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
                $file = './view/' . $viewName . '.php';

                if (!file_exists($file)) {
                    die('View tidak ditemukan: ' . $file);
                }

                if (!empty($data)) {
                    extract($data);
                }

                require $file;
            }

            public function model($modelName)
            {
                $file = './model/' . $modelName . '.php';

                if (!file_exists($file)) {
                    die('Model tidak ditemukan: ' . $file);
                }

                require_once $file;

                $className = basename(
                    str_replace('\\', '/', $modelName)
                );

                if (!class_exists($className)) {
                    die('Class model tidak ditemukan: ' . $className);
                }

                return new $className();
            }
        };
    }

    public function post($key = null)
    {
        if ($key === null) {
            return $_POST;
        }

        return $_POST[$key] ?? null;
    }

    public function get($key = null)
    {
        if ($key === null) {
            return $_GET;
        }

        return $_GET[$key] ?? null;
    }
}
