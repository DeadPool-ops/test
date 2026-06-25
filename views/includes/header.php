<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<body>

<!-- ─────────────────────────────────────────────────────────────────────────
     NAVBAR  —  Customise the links below to match your app's pages.
     Brand name comes from APP_NAME in your .env file.
     ───────────────────────────────────────────────────────────────────────── -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
	<div class="container">

		<!-- Brand -->
		<a class="navbar-brand fw-bold" href="<?php echo site_url('/'); ?>">
			<?php echo getenv('APP_NAME') ?: 'CI3 App'; ?>
		</a>

		<!-- Mobile toggle -->
		<button class="navbar-toggler" type="button"
		        data-bs-toggle="collapse" data-bs-target="#mainNav"
		        aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>

		<!-- Links — add or remove <li> items here -->
		<div class="collapse navbar-collapse" id="mainNav">
			<ul class="navbar-nav me-auto mb-2 mb-lg-0">
				<li class="nav-item">
					<a class="nav-link" href="<?php echo site_url('/'); ?>">Home</a>
				</li>
				<!-- Add your nav links here:
				<li class="nav-item">
					<a class="nav-link" href="<?php echo site_url('about'); ?>">About</a>
				</li>
				-->
			</ul>

			<!-- Right side — e.g. login/register buttons -->
			<div class="d-flex gap-2">
				<!-- Example:
				<a href="<?php echo site_url('login'); ?>" class="btn btn-outline-light btn-sm">Login</a>
				<a href="<?php echo site_url('register'); ?>" class="btn btn-primary btn-sm">Register</a>
				-->
			</div>
		</div>

	</div>
</nav>

<!-- Page content starts here -->
<main class="container py-4">
