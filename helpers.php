<?php
    function basePath(string $path): string {
        return __DIR__ . '/' . ltrim($path, '/\\');
    } 
    /** 
     *load a view
    * @param string $name
    * @param array $data
    *return void
    */

    function loadView($name, $data = []) {
        extract($data);
        require basePath ('app/views/' . $name . '.view.php');
    }

    /** 
     *load a partial
    * @param string $name
    * @param array $data
    *return void
    */

    function loadPartial($name, $data = []) {
        extract($data);
        $partialPath = basePath('app/views/Partials/' . $name . '.php');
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

    function formatSalary($salary) {
        $cleaned = str_replace(['$', ','], '', $salary);
        $number = (float) $cleaned;
        return '$' . number_format($number, 2);
    }

    /**
     * Sanitize data by removing special characters
     * 
     * @param string $dirty The dirty data to sanitize
     * @return string
     */
    function sanitize($dirty) {
        return filter_var(trim($dirty), FILTER_SANITIZE_SPECIAL_CHARS);
    }

    /**
     * Redirect to a given URL
     * 
     * @param string $url The URL to redirect to
     * @return void
     */
    function redirect($url) {
        header('Location: ' . $url);
        exit;
    }

?>