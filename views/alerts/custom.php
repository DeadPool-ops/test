<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/*
 | Custom Bootstrap Alert Renderer
 | Used automatically when USE_SWEETALERT=false in .env.
 |
 | Usage is identical to SweetAlert mode — just call set_alert() in your controller:
 |   set_alert('success', 'Item saved!');
 |   set_alert('error',   'Something went wrong.');
 |   set_alert('warning', 'Please check your input.');
 |   set_alert('info',    'Here is some information.');
 |
 | To customise the appearance, edit the styles in this file.
 | Types map to Bootstrap alert classes: success → success, error → danger, etc.
 */

$CI     =& get_instance();
$_type  = $CI->session->flashdata('alert_type');
$_msg   = $CI->session->flashdata('alert_message');
$_title = $CI->session->flashdata('alert_title');

// Map alert type to Bootstrap class
$_map = [
    'success'  => 'success',
    'error'    => 'danger',
    'warning'  => 'warning',
    'info'     => 'info',
    'question' => 'secondary',
];
$_bs = isset($_map[$_type]) ? $_map[$_type] : 'info';

if ($_type && $_msg):
?>
<div class="alert alert-<?php echo $_bs; ?> alert-dismissible fade show shadow"
     style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px; max-width: 420px;"
     role="alert">
	<?php if ($_title): ?>
		<strong><?php echo html_escape($_title); ?></strong><br>
	<?php endif; ?>
	<?php echo html_escape($_msg); ?>
	<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php
endif;
unset($_type, $_msg, $_title, $_map, $_bs);
?>
