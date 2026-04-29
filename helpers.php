<?php
    function basePath(string $path): string {
        return __DIR__ . '/' . ltrim($path, '/\\');
    } 
    /** 
     *load a view
    * @param string $name
    *return void
    */

    function loadView($name) {
        require basePath ('views/' . $name . '.view.php');
    }

    /** 
     *load a partial
    * @param string $name
    *return void
    */

    function loadPartial($name) {
        $partialPath = basePath('views/Partials/' . $name . '.php');
        if (file_exists($partialPath)) {
            require $partialPath;
        } else {
            echo "Partial not found: " . $name;
        }
    }
    function inspect($value) {
        echo '<pre>';
        var_dump($value);
        echo '</pre>';
    }

?>