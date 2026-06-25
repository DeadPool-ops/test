<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Example controller — lives in controllers/ at the project root.
 * URL: http://localhost/my_ci3_template/example
 *      http://localhost/my_ci3_template/example/hello/World
 *
 * Delete or rename this file once you create your own controllers.
 */
class Example extends CI_Controller {

    public function index() {
        render('example/index', [
            'page_title' => 'Example Page',
            'message'    => 'Root controller is working!',
        ]);
    }

    public function hello($name = 'World') {
        render('example/index', [
            'page_title' => 'Hello',
            'message'    => 'Hello, ' . htmlspecialchars($name) . '!',
        ]);
    }
}
