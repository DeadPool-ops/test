<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 | View Helper
 | ─────────────────────────────────────────────────────────────────────────────
 | Functions:
 |   render($view, $data, $return)   — load a view from views/ with auto-includes
 |   set_alert($type, $msg, $title)  — queue a flash alert for the next page
 |   modal($name)                    — include a file from views/modals/
 |   popup($name)                    — include a file from views/popups/
 |
 | Controlled by .env flags:
 |   VIEWS_PATH          — root views folder name (default: views)
 |   AUTO_INCLUDE_HEAD   — auto-load views/includes/head.php   (default: true)
 |   AUTO_INCLUDE_HEADER — auto-load views/includes/header.php (default: true)
 |   AUTO_INCLUDE_FOOTER — auto-load views/includes/footer.php (default: true)
 |   USE_SWEETALERT      — SweetAlert2 or Bootstrap alerts     (default: true)
 */

// ── Internal: resolve the root views/ path ─────────────────────────────────

if (!function_exists('_views_base'))
{
    function _views_base()
    {
        return rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR
             . (getenv('VIEWS_PATH') ?: 'views') . DIRECTORY_SEPARATOR;
    }
}

// ── Internal: render a single file with extracted $data ────────────────────

if (!function_exists('_render_file'))
{
    function _render_file($__path, array $__data)
    {
        if (!file_exists($__path)) return '';
        $__render = function ($__f, $__d) {
            extract($__d, EXTR_SKIP);
            ob_start();
            include $__f;
            return ob_get_clean();
        };
        return $__render($__path, $__data);
    }
}

// ── Internal: read a boolean env flag ─────────────────────────────────────

if (!function_exists('_env_flag'))
{
    function _env_flag($key, $default = 'true')
    {
        $v = getenv($key);
        return filter_var($v !== false ? $v : $default, FILTER_VALIDATE_BOOLEAN);
    }
}

// ── render() ───────────────────────────────────────────────────────────────

if (!function_exists('render'))
{
    /**
     * Load a view from the root views/ folder, automatically wrapping it
     * with head.php, header.php, and footer.php when the env flags are on.
     *
     * Usage:
     *   render('home/index');
     *   render('products/list', ['products' => $products, 'page_title' => 'Products']);
     *
     * $data keys become variables inside the view and all include files.
     * Pass $page_title to set the browser tab title.
     * Pass $page_styles (HTML string) to inject extra CSS into <head>.
     * Pass $page_scripts (HTML string) to inject extra JS before </body>.
     *
     * @param  string $view    Path relative to views/, without .php extension
     * @param  array  $data    Variables to extract into the view
     * @param  bool   $return  Return output instead of echoing it
     * @return string|void
     */
    function render($view, array $data = [], $return = false)
    {
        $base = _views_base();
        $sep  = DIRECTORY_SEPARATOR;
        $inc  = $base . 'includes' . $sep;
        $out  = '';

        if (_env_flag('AUTO_INCLUDE_HEAD'))   $out .= _render_file($inc . 'head.php',   $data);
        if (_env_flag('AUTO_INCLUDE_HEADER')) $out .= _render_file($inc . 'header.php', $data);

        $view_file = $base . str_replace(['/', '\\'], $sep, $view) . '.php';
        $out .= _render_file($view_file, $data);

        if (_env_flag('AUTO_INCLUDE_FOOTER')) $out .= _render_file($inc . 'footer.php', $data);

        if ($return) return $out;
        echo $out;
    }
}

// ── set_alert() ────────────────────────────────────────────────────────────

if (!function_exists('set_alert'))
{
    /**
     * Queue a flash alert to be displayed on the next page load.
     * The alert is automatically rendered by footer.php.
     *
     * Types: success | error | warning | info | question
     *
     * Usage:
     *   set_alert('success', 'Profile updated!');
     *   set_alert('error',   'Could not save. Please try again.');
     *   set_alert('success', 'Order placed.', 'Great!');  // with title
     *   redirect('dashboard');
     *
     * @param  string $type    Alert type
     * @param  string $message Alert body text
     * @param  string $title   Optional title (shown above message in SweetAlert2)
     */
    function set_alert($type, $message, $title = '')
    {
        $CI =& get_instance();
        $CI->session->set_flashdata('alert_type',    $type);
        $CI->session->set_flashdata('alert_message', $message);
        $CI->session->set_flashdata('alert_title',   $title);
    }
}

// ── modal() ────────────────────────────────────────────────────────────────

if (!function_exists('modal'))
{
    /**
     * Include a Bootstrap modal from views/modals/.
     * Call this anywhere inside a view file.
     *
     * Usage (in a view):
     *   <?php modal('delete_confirm'); ?>
     *
     * Then trigger it with a button:
     *   <button data-bs-toggle="modal" data-bs-target="#deleteModal">Delete</button>
     *
     * @param  string $name  Filename without .php (e.g. 'delete_confirm')
     * @param  array  $data  Variables to pass into the modal file
     */
    function modal($name, array $data = [])
    {
        $path = _views_base() . 'modals' . DIRECTORY_SEPARATOR . $name . '.php';
        echo _render_file($path, $data);
    }
}

// ── popup() ────────────────────────────────────────────────────────────────

if (!function_exists('popup'))
{
    /**
     * Include a popup from views/popups/.
     * Call this anywhere inside a view file.
     *
     * Usage (in a view):
     *   <?php popup('newsletter'); ?>
     *
     * @param  string $name  Filename without .php (e.g. 'newsletter')
     * @param  array  $data  Variables to pass into the popup file
     */
    function popup($name, array $data = [])
    {
        $path = _views_base() . 'popups' . DIRECTORY_SEPARATOR . $name . '.php';
        echo _render_file($path, $data);
    }
}
