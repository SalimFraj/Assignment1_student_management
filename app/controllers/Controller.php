<?php

/**
 * Base Controller
 * Provides helper methods for loading models and views.
 */
class Controller {

    /**
     * Load a model class
     * @param string $model - Model name (e.g., 'User')
     * @return object
     */
    protected function model($model) {
        $modelFile = APP_ROOT . '/app/models/' . $model . '.php';
        if (file_exists($modelFile)) {
            require_once $modelFile;
            return new $model();
        }
        die("Model {$model} not found.");
    }

    /**
     * Load a view with optional data
     * @param string $view - View path (e.g., 'users/login')
     * @param array $data - Data to pass to the view
     */
    protected function view($view, $data = []) {
        $viewFile = APP_ROOT . '/app/views/' . $view . '.php';
        if (file_exists($viewFile)) {
            // Extract data array into variables
            extract($data);
            require_once APP_ROOT . '/app/views/partials/header.php';
            require_once $viewFile;
            require_once APP_ROOT . '/app/views/partials/footer.php';
        } else {
            die("View {$view} not found.");
        }
    }

    /**
     * Redirect helper
     * @param string $path
     */
    protected function redirect($path) {
        header('Location: ' . BASE_URL . $path);
        exit;
    }
}
