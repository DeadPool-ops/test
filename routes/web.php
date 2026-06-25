<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// ─────────────────────────────────────────────────────────────────────────────
//  APPLICATION ROUTES  —  routes/web.php
//
//  This is the ONLY file you need to edit for routing.
//  Never touch application/config/routes.php directly.
//
//  Format:
//      $route['url-pattern'] = 'ControllerName/method';
//
//  Wildcards you can use in URL patterns:
//      (:num)  — matches numbers only       e.g. blog/(:num) → /blog/5
//      (:any)  — matches anything           e.g. pages/(:any) → /pages/about
//
//  The matched value is passed to the method as $1, $2, etc.
// ─────────────────────────────────────────────────────────────────────────────


// ── Home Page ─────────────────────────────────────────────────────────────────
// The controller that loads when someone visits your root URL (/).
// Change 'welcome' to your main controller class name.

$route['default_controller'] = 'welcome';


// ── 404 Page ──────────────────────────────────────────────────────────────────
// Uncomment and point to your custom 404 controller/method.
// Example: create application/controllers/Errors.php with a not_found() method.

// $route['404_override'] = 'errors/not_found';


// ── Your Routes ───────────────────────────────────────────────────────────────
// Add your routes below. Examples:
//
// Static pages:
//   $route['about']              = 'pages/about';
//   $route['contact']            = 'pages/contact';
//   $route['services']           = 'pages/services';
//
// Blog with dynamic ID:
//   $route['blog']               = 'blog/index';
//   $route['blog/(:num)']        = 'blog/post/$1';
//   $route['blog/(:any)']        = 'blog/slug/$1';
//
// User profiles:
//   $route['users']              = 'users/index';
//   $route['users/(:num)']       = 'users/profile/$1';
//
// Admin area:
//   $route['admin']              = 'admin/dashboard';
//   $route['admin/(:any)']       = 'admin/$1';
//
// API:
//   $route['api/products']       = 'api/products/index';
//   $route['api/products/(:num)'] = 'api/products/show/$1';
