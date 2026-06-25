<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!--
  EXAMPLE MODAL — Delete Confirmation
  ─────────────────────────────────────────────────────────────────────────────
  HOW TO USE:
    1. Copy this file and rename it (e.g. modals/delete_product.php)
    2. In your view, call:  <?php modal('delete_product'); ?>
    3. Trigger it with a button:
         <button data-bs-toggle="modal" data-bs-target="#deleteModal">Delete</button>

  The modal() helper loads the file from views/modals/ automatically.
  ─────────────────────────────────────────────────────────────────────────────
-->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">

			<div class="modal-header border-0">
				<h5 class="modal-title text-danger fw-bold" id="deleteModalLabel">
					<i class="fa fa-triangle-exclamation me-2"></i> Confirm Delete
				</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>

			<div class="modal-body">
				<p class="text-muted mb-0">
					Are you sure you want to delete this item?
					<strong>This action cannot be undone.</strong>
				</p>
			</div>

			<div class="modal-footer border-0">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
				<!-- Point the form action to your delete route -->
				<form action="<?php echo site_url('your-controller/delete'); ?>" method="post">
					<?php /* Add hidden fields if needed: */ ?>
					<!-- <input type="hidden" name="id" value=""> -->
					<button type="submit" class="btn btn-danger">Yes, Delete</button>
				</form>
			</div>

		</div>
	</div>
</div>
