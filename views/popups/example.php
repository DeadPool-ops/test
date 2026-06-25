<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!--
  EXAMPLE POPUP — Newsletter Subscribe
  ─────────────────────────────────────────────────────────────────────────────
  HOW TO USE:
    1. Copy this file and rename it (e.g. popups/newsletter.php)
    2. In your view, call:  <?php popup('newsletter'); ?>
    3. Trigger with JS:  document.getElementById('newsletterPopup').classList.add('show')
       Or auto-show on page load (see the <script> block below).

  The popup() helper loads the file from views/popups/ automatically.
  ─────────────────────────────────────────────────────────────────────────────
-->
<style>
.ci3-popup-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.55);
    z-index: 10000;
    align-items: center;
    justify-content: center;
}
.ci3-popup-overlay.show { display: flex; }
.ci3-popup-box {
    background: #fff;
    border-radius: 12px;
    padding: 32px;
    max-width: 420px;
    width: 90%;
    position: relative;
    box-shadow: 0 20px 60px rgba(0,0,0,0.25);
    animation: popIn 0.2s ease;
}
@keyframes popIn { from { transform: scale(0.92); opacity: 0; } to { transform: scale(1); opacity: 1; } }
.ci3-popup-close {
    position: absolute;
    top: 14px; right: 16px;
    background: none;
    border: none;
    font-size: 20px;
    cursor: pointer;
    color: #6b7280;
    line-height: 1;
}
</style>

<div class="ci3-popup-overlay" id="newsletterPopup">
	<div class="ci3-popup-box">
		<button class="ci3-popup-close" onclick="document.getElementById('newsletterPopup').classList.remove('show')">&times;</button>
		<h4 class="fw-bold mb-2">Stay in the loop</h4>
		<p class="text-muted mb-4">Get the latest updates delivered to your inbox.</p>
		<form action="<?php echo site_url('subscribe'); ?>" method="post">
			<div class="mb-3">
				<input type="email" name="email" class="form-control" placeholder="Your email address" required>
			</div>
			<button type="submit" class="btn btn-primary w-100">Subscribe</button>
		</form>
	</div>
</div>

<script>
// Auto-show after 3 seconds on first visit (uses localStorage to avoid repeating)
document.addEventListener('DOMContentLoaded', function () {
    if (!localStorage.getItem('newsletter_shown')) {
        setTimeout(function () {
            document.getElementById('newsletterPopup').classList.add('show');
            localStorage.setItem('newsletter_shown', '1');
        }, 3000);
    }
});
// Close on overlay click
document.getElementById('newsletterPopup').addEventListener('click', function (e) {
    if (e.target === this) this.classList.remove('show');
});
</script>
