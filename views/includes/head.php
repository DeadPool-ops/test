<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php
		$_app  = getenv('APP_NAME') ?: 'CI3 App';
		$_title = isset($page_title) ? html_escape($page_title) . ' — ' . $_app : $_app;
		echo $_title;
	?></title>

	<!-- Bootstrap 5 -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

	<!-- Font Awesome 6 -->
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

	<?php if (filter_var(getenv('USE_SWEETALERT') ?: 'true', FILTER_VALIDATE_BOOLEAN)): ?>
	<!-- SweetAlert2 CSS -->
	<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
	<?php endif; ?>

	<!-- Your app styles -->
	<link href="<?php echo base_url('assets/css/app.css'); ?>" rel="stylesheet">

	<?php
	// Output any page-specific <style> or <link> tags passed as $page_styles
	if (!empty($page_styles)) echo $page_styles;
	?>
</head>
