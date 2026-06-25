<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/*
 | SweetAlert2 Flash Renderer
 | Automatically included by footer.php when USE_SWEETALERT=true.
 |
 | In your controller, trigger an alert with:
 |   set_alert('success', 'Item saved!');
 |   set_alert('error',   'Something went wrong.');
 |   set_alert('warning', 'Check your input.');
 |   set_alert('info',    'Please note this.');
 |
 | With an optional title:
 |   set_alert('success', 'Your profile was updated.', 'Done!');
 |
 | Types: success | error | warning | info | question
 */

$CI      =& get_instance();
$_type   = $CI->session->flashdata('alert_type');
$_msg    = $CI->session->flashdata('alert_message');
$_title  = $CI->session->flashdata('alert_title');

if ($_type && $_msg):
	$_safe_type  = htmlspecialchars($_type,  ENT_QUOTES, 'UTF-8');
	$_safe_msg   = addslashes(htmlspecialchars($_msg,   ENT_QUOTES, 'UTF-8'));
	$_safe_title = addslashes(htmlspecialchars($_title ?: '', ENT_QUOTES, 'UTF-8'));
?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        icon:              '<?php echo $_safe_type; ?>',
        <?php if ($_title): ?>title: '<?php echo $_safe_title; ?>',<?php endif; ?>
        text:              '<?php echo $_safe_msg; ?>',
        toast:             true,
        position:          'top-end',
        showConfirmButton: false,
        timer:             4000,
        timerProgressBar:  true,
    });
});
</script>
<?php
endif;
unset($_type, $_msg, $_title, $_safe_type, $_safe_msg, $_safe_title);
?>
