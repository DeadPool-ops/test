<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

</main><!-- /container — opened in header.php -->

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php if (filter_var(getenv('USE_SWEETALERT') ?: 'true', FILTER_VALIDATE_BOOLEAN)): ?>
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<?php endif; ?>

<!-- Your app scripts -->
<script src="<?php echo base_url('assets/js/app.js'); ?>"></script>

<?php
// ── Flash alert renderer ───────────────────────────────────────────────────
// set_alert() in your controller sets flashdata that gets rendered here.
$_alerts_dir = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR
             . (getenv('VIEWS_PATH') ?: 'views') . DIRECTORY_SEPARATOR
             . 'alerts' . DIRECTORY_SEPARATOR;

$_use_sa = filter_var(getenv('USE_SWEETALERT') ?: 'true', FILTER_VALIDATE_BOOLEAN);

if ($_use_sa && file_exists($_alerts_dir . 'sweetalert.php')) {
    include $_alerts_dir . 'sweetalert.php';
} elseif (file_exists($_alerts_dir . 'custom.php')) {
    include $_alerts_dir . 'custom.php';
}
unset($_alerts_dir, $_use_sa);
?>

<?php
// Output any page-specific <script> blocks passed as $page_scripts
if (!empty($page_scripts)) echo $page_scripts;
?>

</body>
</html>
