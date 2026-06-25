<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>CI3 Starter Template — by Uday Sharma</title>
	<style>
		*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

		body {
			font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
			background: #0f0f17;
			color: #e0e0e0;
			min-height: 100vh;
			display: flex;
			flex-direction: column;
		}

		/* ── Header ── */
		header {
			background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
			padding: 60px 20px 50px;
			text-align: center;
			position: relative;
			overflow: hidden;
		}
		header::before {
			content: '';
			position: absolute;
			inset: 0;
			background: radial-gradient(ellipse at 50% 0%, rgba(82, 130, 255, 0.15) 0%, transparent 70%);
		}
		header .badge {
			display: inline-block;
			background: rgba(82, 130, 255, 0.15);
			border: 1px solid rgba(82, 130, 255, 0.4);
			color: #7ba7ff;
			font-size: 12px;
			font-weight: 600;
			letter-spacing: 2px;
			text-transform: uppercase;
			padding: 6px 16px;
			border-radius: 20px;
			margin-bottom: 24px;
		}
		header h1 {
			font-size: clamp(2rem, 5vw, 3.4rem);
			font-weight: 700;
			color: #ffffff;
			line-height: 1.2;
			margin-bottom: 16px;
			position: relative;
		}
		header h1 span {
			background: linear-gradient(90deg, #5282ff, #a78bfa);
			-webkit-background-clip: text;
			-webkit-text-fill-color: transparent;
			background-clip: text;
		}
		header p.tagline {
			font-size: 1.1rem;
			color: #9ca3af;
			max-width: 580px;
			margin: 0 auto 36px;
			line-height: 1.7;
		}
		.cta-group {
			display: flex;
			gap: 14px;
			justify-content: center;
			flex-wrap: wrap;
			position: relative;
		}
		.btn {
			display: inline-block;
			padding: 13px 30px;
			border-radius: 8px;
			font-size: 15px;
			font-weight: 600;
			text-decoration: none;
			transition: transform 0.15s, box-shadow 0.15s;
		}
		.btn:hover { transform: translateY(-2px); }
		.btn-primary {
			background: linear-gradient(135deg, #5282ff, #7c5cfc);
			color: #fff;
			box-shadow: 0 4px 20px rgba(82, 130, 255, 0.35);
		}
		.btn-primary:hover { box-shadow: 0 6px 28px rgba(82, 130, 255, 0.55); }
		.btn-outline {
			border: 1px solid rgba(255,255,255,0.2);
			color: #d1d5db;
			background: rgba(255,255,255,0.05);
		}
		.btn-outline:hover { border-color: rgba(255,255,255,0.4); color: #fff; }

		/* ── Main ── */
		main {
			flex: 1;
			max-width: 960px;
			width: 100%;
			margin: 0 auto;
			padding: 60px 20px;
		}

		/* ── About Card ── */
		.about-card {
			background: #1a1a2e;
			border: 1px solid rgba(255,255,255,0.08);
			border-radius: 16px;
			padding: 40px;
			margin-bottom: 40px;
			display: grid;
			grid-template-columns: auto 1fr;
			gap: 32px;
			align-items: start;
		}
		.avatar {
			width: 90px;
			height: 90px;
			border-radius: 50%;
			background: linear-gradient(135deg, #5282ff, #a78bfa);
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 2.4rem;
			flex-shrink: 0;
		}
		.about-text h2 {
			font-size: 1.45rem;
			color: #fff;
			margin-bottom: 4px;
		}
		.about-text .role {
			font-size: 0.85rem;
			color: #7ba7ff;
			font-weight: 600;
			letter-spacing: 1px;
			text-transform: uppercase;
			margin-bottom: 16px;
		}
		.about-text p {
			color: #9ca3af;
			line-height: 1.75;
			margin-bottom: 12px;
			font-size: 0.97rem;
		}
		.about-text p:last-child { margin-bottom: 0; }
		.about-text strong { color: #d1d5db; }

		/* ── Why section ── */
		.section-title {
			font-size: 1.1rem;
			font-weight: 700;
			color: #fff;
			letter-spacing: 0.5px;
			margin-bottom: 20px;
			display: flex;
			align-items: center;
			gap: 10px;
		}
		.section-title::after {
			content: '';
			flex: 1;
			height: 1px;
			background: rgba(255,255,255,0.08);
		}

		/* ── Problem/Solution cards ── */
		.cards-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
			gap: 20px;
			margin-bottom: 40px;
		}
		.card {
			background: #1a1a2e;
			border: 1px solid rgba(255,255,255,0.08);
			border-radius: 12px;
			padding: 28px;
		}
		.card .icon {
			font-size: 1.8rem;
			margin-bottom: 14px;
		}
		.card h3 {
			font-size: 1rem;
			color: #fff;
			margin-bottom: 10px;
		}
		.card p {
			font-size: 0.9rem;
			color: #9ca3af;
			line-height: 1.65;
		}
		.card.highlight {
			border-color: rgba(82, 130, 255, 0.3);
			background: linear-gradient(135deg, rgba(82,130,255,0.08), rgba(124,92,252,0.08));
		}

		/* ── Quick start box ── */
		.quickstart {
			background: #1a1a2e;
			border: 1px solid rgba(255,255,255,0.08);
			border-radius: 12px;
			padding: 32px;
		}
		.quickstart ol {
			margin: 0 0 0 18px;
			color: #9ca3af;
			line-height: 2;
			font-size: 0.95rem;
		}
		.quickstart ol li strong { color: #d1d5db; }
		.quickstart code {
			background: rgba(82,130,255,0.12);
			color: #7ba7ff;
			padding: 2px 7px;
			border-radius: 4px;
			font-family: 'Consolas', 'Courier New', monospace;
			font-size: 0.88rem;
		}
		.quickstart .read-more {
			margin-top: 22px;
			padding-top: 20px;
			border-top: 1px solid rgba(255,255,255,0.06);
			font-size: 0.9rem;
			color: #9ca3af;
		}
		.quickstart .read-more a {
			color: #7ba7ff;
			text-decoration: none;
			font-weight: 600;
		}
		.quickstart .read-more a:hover { text-decoration: underline; }

		/* ── Footer ── */
		footer {
			text-align: center;
			padding: 24px 20px;
			font-size: 12px;
			color: #4b5563;
			border-top: 1px solid rgba(255,255,255,0.05);
		}
		footer a { color: #5282ff; text-decoration: none; }

		@media (max-width: 600px) {
			.about-card { grid-template-columns: 1fr; }
			.avatar { width: 70px; height: 70px; font-size: 1.8rem; }
		}
	</style>
</head>
<body>

<header>
	<div class="badge">CodeIgniter 3 &nbsp;·&nbsp; Starter Template</div>
	<h1>Build Faster with <span>CI3 Template</span></h1>
	<p class="tagline">
		A ready-to-use CodeIgniter 3 starter template designed for developers and designers
		who want to skip the boilerplate and start building immediately.
	</p>
	<div class="cta-group">
		<a href="<?php echo site_url('welcome/readme'); ?>" class="btn btn-primary">Read the Docs &rarr;</a>
		<a href="https://codeigniter.com/userguide3/" target="_blank" class="btn btn-outline">CI3 User Guide</a>
	</div>
</header>

<main>

	<!-- About the Creator -->
	<p class="section-title">About the Creator</p>
	<div class="about-card">
		<div class="avatar">&#x1F468;&#x200D;&#x1F4BB;</div>
		<div class="about-text">
			<h2>Uday Sharma</h2>
			<p class="role">B.Tech Graduate &nbsp;·&nbsp; Full-Stack Developer</p>
			<p>
				Hi, I'm <strong>Uday Sharma</strong>, a B.Tech graduate with a passion for building practical tools
				that solve real problems for developers. I created this template during the rise of the AI development
				era — a time when writing entire applications using AI prompts is entirely possible, but not always
				accessible to everyone.
			</p>
			<p>
				New developers often hit a wall: AI tools are powerful, but <strong>token limits</strong> mean you can't
				just paste your entire project structure into a prompt and expect magic. You need a solid, structured
				starting point — one that's already configured, already organized, and ready to build on.
				<strong>That's exactly what this template is.</strong>
			</p>
			<p>
				Whether you're working with AI tools or writing every line yourself, this template cuts out hours of
				repetitive setup so you can focus on what actually matters — <strong>building your product</strong>.
			</p>
		</div>
	</div>

	<!-- Why This Exists -->
	<p class="section-title">Why This Template Exists</p>
	<div class="cards-grid">
		<div class="card">
			<div class="icon">&#x26A1;</div>
			<h3>The AI Era Problem</h3>
			<p>
				AI tools like Claude, ChatGPT, and Copilot have changed how we build software. But every new project
				still requires the same tedious setup — folder structure, config files, base controllers, database
				connections. AI can't always do this for you when token limits kick in.
			</p>
		</div>
		<div class="card">
			<div class="icon">&#x1F9F1;</div>
			<h3>Boilerplate Kills Momentum</h3>
			<p>
				When you start a new CI3 project, you spend the first few hours on setup instead of features.
				This template eliminates that friction. Everything is pre-wired so you can jump
				straight into writing your application logic.
			</p>
		</div>
		<div class="card highlight">
			<div class="icon">&#x1F3AF;</div>
			<h3>Made for Real Developers</h3>
			<p>
				Whether you're a student learning PHP, a freelancer working on a client project, or a developer
				maintaining a legacy CI3 app — this template is designed to make your daily life a little easier
				and your workflow a lot faster.
			</p>
		</div>
	</div>

	<!-- Quick Start -->
	<p class="section-title">Quick Start</p>
	<div class="quickstart">
		<ol>
			<li><strong>Clone or download</strong> this template into your <code>htdocs</code> (XAMPP) or <code>www</code> (WAMP) folder.</li>
			<li><strong>Create a database</strong> in phpMyAdmin and update <code>application/config/database.php</code> with your credentials.</li>
			<li><strong>Set your base URL</strong> in <code>application/config/config.php</code> — e.g., <code>http://localhost/my_ci3_template/</code>.</li>
			<li><strong>Visit the URL</strong> in your browser. If you see this page, you're all set.</li>
			<li><strong>Start building</strong> — create controllers in <code>application/controllers/</code> and views in <code>application/views/</code>.</li>
		</ol>
		<div class="read-more">
			Need more detail? <a href="<?php echo site_url('welcome/readme'); ?>">Read the full documentation &rarr;</a>
		</div>
	</div>

</main>

<footer>
	Built with &#x2764;&#xFE0F; by Uday Sharma &nbsp;·&nbsp;
	Powered by <a href="https://codeigniter.com" target="_blank">CodeIgniter 3</a> &nbsp;·&nbsp;
	Page rendered in <strong><?php echo '{elapsed_time}'; ?></strong> seconds
</footer>

</body>
</html>
