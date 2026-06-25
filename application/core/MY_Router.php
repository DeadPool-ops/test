<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MY_Router — extends CI3's Router to also search the root controllers/ folder.
 *
 * How it works:
 *   APPPATH = FCPATH . 'application/'
 *   CI3 normally requires controllers at: APPPATH . 'controllers/ControllerName.php'
 *   The final include in CodeIgniter.php is:
 *       require_once(APPPATH.'controllers/'.$RTR->fetch_directory().$class.'.php')
 *
 *   By setting $this->directory = '../../controllers/', the resolved path becomes:
 *       APPPATH/controllers/../../controllers/ControllerName.php
 *     = FCPATH/controllers/ControllerName.php
 *
 *   application/controllers/ takes priority — root controllers/ is only used when
 *   the file does NOT exist in application/controllers/.
 */
class MY_Router extends CI_Router {

    protected function _validate_request($segments) {
        if (empty($segments) || $this->directory !== '') {
            return parent::_validate_request($segments);
        }

        $root = FCPATH . 'controllers' . DIRECTORY_SEPARATOR;

        // ── Root-level controller: controllers/Blog.php → /blog/... ──────────
        $ctrl = $this->translate_uri_dashes
            ? str_replace('-', '_', ucfirst($segments[0]))
            : ucfirst($segments[0]);

        if (
            file_exists($root . $ctrl . '.php') &&
            !file_exists(APPPATH . 'controllers/' . $ctrl . '.php')
        ) {
            $this->directory = '../../controllers/';
            $this->set_class($ctrl);
            $this->set_method(isset($segments[1]) ? $segments[1] : 'index');
            return array_slice($segments, 0, 1);
        }

        // ── Sub-directory controller: controllers/admin/Dashboard.php ─────────
        if (count($segments) >= 2 && is_dir($root . $segments[0])) {
            $sub  = $segments[0];
            $ctrl = $this->translate_uri_dashes
                ? str_replace('-', '_', ucfirst($segments[1]))
                : ucfirst($segments[1]);

            if (
                file_exists($root . $sub . DIRECTORY_SEPARATOR . $ctrl . '.php') &&
                !file_exists(APPPATH . 'controllers/' . $sub . DIRECTORY_SEPARATOR . $ctrl . '.php')
            ) {
                $this->directory = '../../controllers/' . $sub . '/';
                $this->set_class($ctrl);
                $this->set_method(isset($segments[2]) ? $segments[2] : 'index');
                return array_slice($segments, 0, 2);
            }
        }

        // ── Fall back to application/controllers/ ─────────────────────────────
        return parent::_validate_request($segments);
    }
}
