<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Documentation — CI3 Starter Template</title>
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

		/* ── Top bar ── */
		.topbar {
			background: #1a1a2e;
			border-bottom: 1px solid rgba(255,255,255,0.07);
			padding: 14px 24px;
			display: flex;
			align-items: center;
			gap: 16px;
		}
		.topbar a.back {
			color: #7ba7ff;
			text-decoration: none;
			font-size: 14px;
			font-weight: 600;
			display: flex;
			align-items: center;
			gap: 6px;
		}
		.topbar a.back:hover { color: #a3bfff; }
		.topbar .title {
			font-size: 15px;
			color: #9ca3af;
		}
		.topbar .title strong { color: #fff; }

		/* ── Layout ── */
		.layout {
			display: flex;
			flex: 1;
			max-width: 1100px;
			width: 100%;
			margin: 0 auto;
			padding: 40px 20px;
			gap: 40px;
		}

		/* ── Sidebar ── */
		nav.sidebar {
			width: 220px;
			flex-shrink: 0;
		}
		nav.sidebar .nav-label {
			font-size: 10px;
			font-weight: 700;
			letter-spacing: 1.5px;
			text-transform: uppercase;
			color: #4b5563;
			margin: 20px 0 8px;
		}
		nav.sidebar .nav-label:first-child { margin-top: 0; }
		nav.sidebar a {
			display: block;
			padding: 7px 12px;
			border-radius: 6px;
			color: #9ca3af;
			text-decoration: none;
			font-size: 14px;
			transition: background 0.1s, color 0.1s;
		}
		nav.sidebar a:hover { background: rgba(255,255,255,0.06); color: #fff; }

		/* ── Content ── */
		article {
			flex: 1;
			min-width: 0;
		}

		article h1 {
			font-size: 2rem;
			color: #fff;
			margin-bottom: 10px;
		}
		article .subtitle {
			color: #9ca3af;
			font-size: 1rem;
			margin-bottom: 36px;
			padding-bottom: 24px;
			border-bottom: 1px solid rgba(255,255,255,0.07);
			line-height: 1.6;
		}

		/* Section headings */
		.doc-section {
			margin-bottom: 48px;
			scroll-margin-top: 24px;
		}
		.doc-section h2 {
			font-size: 1.25rem;
			color: #fff;
			margin-bottom: 16px;
			padding-bottom: 10px;
			border-bottom: 1px solid rgba(255,255,255,0.08);
			display: flex;
			align-items: center;
			gap: 10px;
		}
		.doc-section h2 .num {
			background: linear-gradient(135deg, #5282ff, #7c5cfc);
			color: #fff;
			font-size: 11px;
			font-weight: 700;
			width: 22px;
			height: 22px;
			border-radius: 50%;
			display: inline-flex;
			align-items: center;
			justify-content: center;
		}
		.doc-section h3 {
			font-size: 1rem;
			color: #d1d5db;
			margin: 20px 0 10px;
		}
		.doc-section p {
			color: #9ca3af;
			line-height: 1.75;
			margin-bottom: 14px;
			font-size: 0.95rem;
		}
		.doc-section p strong { color: #d1d5db; }
		.doc-section ul, .doc-section ol {
			color: #9ca3af;
			padding-left: 20px;
			line-height: 1.9;
			font-size: 0.95rem;
			margin-bottom: 14px;
		}
		.doc-section ul li strong, .doc-section ol li strong { color: #d1d5db; }

		/* Code block */
		pre {
			background: #111827;
			border: 1px solid rgba(255,255,255,0.08);
			border-radius: 10px;
			padding: 20px;
			overflow-x: auto;
			margin: 16px 0;
		}
		pre code {
			font-family: 'Consolas', 'Courier New', monospace;
			font-size: 13px;
			color: #a5f3fc;
			line-height: 1.7;
		}
		code {
			background: rgba(82,130,255,0.12);
			color: #7ba7ff;
			padding: 2px 7px;
			border-radius: 4px;
			font-family: 'Consolas', 'Courier New', monospace;
			font-size: 0.87rem;
		}
		pre code {
			background: none;
			color: inherit;
			padding: 0;
		}

		/* File tree */
		.file-tree {
			background: #111827;
			border: 1px solid rgba(255,255,255,0.08);
			border-radius: 10px;
			padding: 20px;
			font-family: 'Consolas', 'Courier New', monospace;
			font-size: 13px;
			color: #d1d5db;
			line-height: 1.8;
		}
		.file-tree .dir { color: #7ba7ff; }
		.file-tree .comment { color: #6b7280; font-style: italic; }

		/* Step boxes */
		.steps { display: flex; flex-direction: column; gap: 14px; }
		.step {
			background: #1a1a2e;
			border: 1px solid rgba(255,255,255,0.07);
			border-left: 3px solid #5282ff;
			border-radius: 8px;
			padding: 18px 20px;
		}
		.step .step-title {
			font-weight: 600;
			color: #fff;
			font-size: 0.95rem;
			margin-bottom: 6px;
		}
		.step p { margin: 0; font-size: 0.9rem; }

		/* Info/tip boxes */
		.tip {
			background: rgba(82,130,255,0.08);
			border: 1px solid rgba(82,130,255,0.25);
			border-radius: 8px;
			padding: 16px 20px;
			font-size: 0.9rem;
			color: #9ca3af;
			margin: 16px 0;
		}
		.tip strong { color: #7ba7ff; }

		.warn {
			background: rgba(251,191,36,0.08);
			border: 1px solid rgba(251,191,36,0.25);
			border-radius: 8px;
			padding: 16px 20px;
			font-size: 0.9rem;
			color: #9ca3af;
			margin: 16px 0;
		}
		.warn strong { color: #fbbf24; }

		/* ── Footer ── */
		footer {
			text-align: center;
			padding: 20px;
			font-size: 12px;
			color: #4b5563;
			border-top: 1px solid rgba(255,255,255,0.05);
		}
		footer a { color: #5282ff; text-decoration: none; }

		@media (max-width: 720px) {
			nav.sidebar { display: none; }
			.layout { padding: 24px 16px; }
		}
	</style>
</head>
<body>

<!-- Top bar -->
<div class="topbar">
	<a href="<?php echo site_url('/'); ?>" class="back">&#x2190; Home</a>
	<span class="title"><strong>CI3 Starter Template</strong> &nbsp;/&nbsp; Documentation</span>
</div>

<div class="layout">

	<!-- Sidebar navigation -->
	<nav class="sidebar">
		<div class="nav-label">Getting Started</div>
		<a href="#requirements">Requirements</a>
		<a href="#installation">Installation</a>
		<a href="#configuration">.env Configuration</a>

		<div class="nav-label">Project Structure</div>
		<a href="#structure">Folder Structure</a>
		<a href="#controllers">Controllers</a>
		<a href="#views">Views</a>
		<a href="#models">Models</a>

		<div class="nav-label">Root-Level Development</div>
		<a href="#root-dev">Root Controllers &amp; Models</a>
	<div class="nav-label">Working with CI3</div>
		<a href="#routing">Routing</a>
		<a href="#database">Database</a>
		<a href="#helpers">Helpers &amp; Libraries</a>

		<div class="nav-label">Built-in Helpers</div>
		<a href="#pagination-helper">Pagination Helper</a>
		<a href="#cart-helper">Cart Helper</a>

		<div class="nav-label">Views System</div>
		<a href="#views-system">render() &amp; Auto-Includes</a>
		<a href="#alerts">Alerts (SweetAlert2)</a>
		<a href="#modals-popups">Modals &amp; Popups</a>

		<div class="nav-label">For AI Users</div>
		<a href="#ai-tips">Using AI with This Template</a>
	</nav>

	<!-- Main content -->
	<article>
		<h1>Documentation</h1>
		<p class="subtitle">
			Everything you need to get this CodeIgniter 3 starter template running on your local machine
			and start building your application within minutes.
		</p>

		<!-- Requirements -->
		<div class="doc-section" id="requirements">
			<h2><span class="num">1</span> Requirements</h2>
			<p>Before you begin, make sure your local environment has the following:</p>
			<ul>
				<li><strong>XAMPP / WAMP / LAMP</strong> — or any Apache + PHP stack</li>
				<li><strong>PHP 7.2 or higher</strong> (PHP 8.x supported with CI3 patches)</li>
				<li><strong>MySQL 5.7+</strong> — for database features</li>
				<li><strong>A modern web browser</strong> — Chrome, Firefox, Edge</li>
			</ul>
			<div class="tip">
				<strong>Tip:</strong> XAMPP is the easiest way to get started on Windows. Download it from
				<strong>apachefriends.org</strong> and install it with default settings.
			</div>
		</div>

		<!-- Installation -->
		<div class="doc-section" id="installation">
			<h2><span class="num">2</span> Installation</h2>
			<div class="steps">
				<div class="step">
					<div class="step-title">Step 1 — Place the template in your web root</div>
					<p>Copy or clone this template folder into your <code>htdocs</code> directory (XAMPP) or <code>www</code> directory (WAMP).</p>
				</div>
				<div class="step">
					<div class="step-title">Step 2 — Copy .env.example to .env</div>
					<p>In the project root, copy <code>.env.example</code> and rename the copy to <code>.env</code>. This is your local config file — never commit it to git.</p>
				</div>
				<div class="step">
					<div class="step-title">Step 3 — Create a database</div>
					<p>Open <code>http://localhost/phpmyadmin</code>, create a new database (e.g., <code>my_ci3_db</code>), and note the name.</p>
				</div>
				<div class="step">
					<div class="step-title">Step 4 — Fill in your .env values</div>
					<p>Open <code>.env</code> and set your <code>BASE_URL</code>, <code>DB_DATABASE</code>, <code>DB_USERNAME</code>, and <code>DB_PASSWORD</code>. That's all — no other files need editing.</p>
				</div>
				<div class="step">
					<div class="step-title">Step 5 — Visit your URL</div>
					<p>Navigate to <code>http://localhost/my_ci3_template/</code>. If you see the welcome page, everything is working.</p>
				</div>
			</div>
		</div>

		<!-- Configuration -->
		<div class="doc-section" id="configuration">
			<h2><span class="num">3</span> Configuration via .env</h2>
			<p>
				All environment-specific settings live in the <code>.env</code> file in the project root.
				You never need to edit <code>application/config/</code> files for common settings.
			</p>

			<h3>Application settings</h3>
			<pre><code># Environment: development | testing | production
CI_ENV=development

# Your local URL (with trailing slash)
BASE_URL=http://localhost/my_ci3_template/

# Random 32+ character string for encryption & sessions
ENCRYPTION_KEY=your-secret-key-here</code></pre>

			<h3>Database</h3>
			<pre><code>DB_HOSTNAME=localhost
DB_USERNAME=root
DB_PASSWORD=          # blank for XAMPP default
DB_DATABASE=my_ci3_db
DB_PORT=3306
DB_PREFIX=            # optional table prefix, e.g. app_
DB_DEBUG=true         # set to false in production</code></pre>

			<h3>Logging</h3>
			<pre><code># 0=off | 1=errors | 2=debug | 3=info | 4=all
LOG_THRESHOLD=1</code></pre>

			<h3>Session</h3>
			<pre><code>SESS_DRIVER=files         # files | database | redis | memcached
SESS_COOKIE_NAME=ci_session
SESS_EXPIRATION=7200      # seconds (0 = until browser closes)
SESS_SAVE_PATH=           # blank = system temp; or table name for DB driver</code></pre>

			<h3>CSRF Protection</h3>
			<pre><code>CSRF_PROTECTION=false     # set to true when handling forms in production
CSRF_EXPIRE=7200
CSRF_REGENERATE=true</code></pre>

			<h3>Autoloaded libraries &amp; helpers</h3>
			<pre><code>AUTOLOAD_LIBRARIES=database,session,form_validation,email,pagination,upload
AUTOLOAD_HELPERS=url,form,html,security,file,text,cookie,date</code></pre>

			<h3>Routing (edit routes/web.php)</h3>
			<p>Route definitions live in <code>routes/web.php</code> at the project root — never touch <code>application/config/routes.php</code>:</p>
			<pre><code>$route['default_controller'] = 'welcome';
$route['your-url']           = 'controller/method';</code></pre>

			<div class="tip">
				<strong>Security:</strong> Add <code>.env</code> to your <code>.gitignore</code> so credentials are never pushed to a repository. Commit <code>.env.example</code> instead — it has all the keys but no sensitive values.
			</div>
		</div>

		<!-- Folder Structure -->
		<div class="doc-section" id="structure">
			<h2><span class="num">4</span> Folder Structure</h2>
			<p>Here's what each important folder does:</p>
			<div class="file-tree">
<span class="dir">my_ci3_template/</span><br>
├── <span class="dir">controllers/</span>          <span class="comment"># YOUR controllers — work here, not in application/</span><br>
│   └── Example.php           <span class="comment"># Sample — copy and rename</span><br>
├── <span class="dir">models/</span>               <span class="comment"># YOUR models — work here, not in application/</span><br>
│   └── Example_model.php     <span class="comment"># Sample — copy and rename</span><br>
├── <span class="dir">views/</span>                <span class="comment"># YOUR views (use render() to load these)</span><br>
│   ├── <span class="dir">includes/</span>         <span class="comment"># head.php, header.php, footer.php</span><br>
│   ├── <span class="dir">alerts/</span>           <span class="comment"># sweetalert.php, custom.php</span><br>
│   ├── <span class="dir">modals/</span>           <span class="comment"># Bootstrap modal components</span><br>
│   ├── <span class="dir">popups/</span>           <span class="comment"># Popup components</span><br>
│   └── <span class="dir">your-page/</span>        <span class="comment"># e.g. views/home/index.php</span><br>
├── <span class="dir">routes/web.php</span>        <span class="comment"># All URL routes — edit here</span><br>
├── <span class="dir">assets/</span>               <span class="comment"># Static files served to the browser</span><br>
│   ├── <span class="dir">css/app.css</span>       <span class="comment"># Your custom styles</span><br>
│   └── <span class="dir">js/app.js</span>         <span class="comment"># Your custom scripts</span><br>
├── <span class="dir">application/</span>          <span class="comment"># CI3 internals — driven by .env, rarely touched</span><br>
│   ├── <span class="dir">config/</span>           <span class="comment"># Do not edit — driven by .env</span><br>
│   └── <span class="dir">helpers/</span>          <span class="comment"># view_helper, pagination_helper, cart_helper</span><br>
├── <span class="dir">system/</span>               <span class="comment"># CI3 core — never modify</span><br>
├── .env                      <span class="comment"># Your local config (never commit)</span><br>
├── .env.example              <span class="comment"># Safe-to-commit env template</span><br>
└── index.php                 <span class="comment"># Application entry point</span>
			</div>
			<div class="warn">
				<strong>Rule #1:</strong> Never modify anything inside the <code>system/</code> folder.
				Your everyday work goes in the three root folders: <code>controllers/</code>, <code>models/</code>, <code>views/</code>.
				Touch <code>application/</code> only for advanced configuration.
			</div>
		</div>

		<!-- Controllers -->
		<div class="doc-section" id="controllers">
			<h2><span class="num">5</span> Controllers</h2>
			<p>
				Controllers are PHP classes that handle incoming requests. Each public method maps to a URL segment.
				Create them in the root <code>controllers/</code> folder — no need to go inside <code>application/</code>.
			</p>
			<pre><code>&lt;?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog extends CI_Controller {

    public function index() {
        render('blog/index');
    }

    public function post($id) {
        $data['post'] = $this->load->model('Post_model') && $this->Post_model->get($id);
        render('blog/post', ['post' => $data['post']]);
    }
}</code></pre>
			<p>The above maps to: <code>http://localhost/my_ci3_template/blog/</code> and <code>/blog/post/5</code></p>
			<div class="tip">
				<strong>See <a href="#root-dev">Section 17</a></strong> for the full root controllers &amp; models guide — how subdirectories, fallback, and priority work.
			</div>
		</div>

		<!-- Views -->
		<div class="doc-section" id="views">
			<h2><span class="num">6</span> Views</h2>
			<p>Views are your HTML templates stored in <code>application/views/</code>. You can pass data from the controller:</p>
			<pre><code>// In your controller:
$data['title']   = 'My Page';
$data['message'] = 'Hello World';
$this->load->view('my_page', $data);

// In application/views/my_page.php:
&lt;h1&gt;&lt;?php echo $title; ?&gt;&lt;/h1&gt;
&lt;p&gt;&lt;?php echo $message; ?&gt;&lt;/p&gt;</code></pre>
			<div class="tip">
				<strong>Tip:</strong> Organise views into subfolders, e.g., <code>views/blog/index.php</code>,
				and load them with <code>$this->load->view('blog/index')</code>.
			</div>
		</div>

		<!-- Models -->
		<div class="doc-section" id="models">
			<h2><span class="num">7</span> Models</h2>
			<p>Models handle all database interaction. Create them in the root <code>models/</code> folder — no need to go inside <code>application/</code>:</p>
			<pre><code>&lt;?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Post_model extends CI_Model {

    protected $table = 'posts';

    public function get_all() {
        return $this->db->get($this->table)->result();
    }

    public function get($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function insert(array $data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
}</code></pre>
			<p>Load the model in a controller: <code>$this->load->model('Post_model');</code></p>
			<div class="tip">
				<strong>See <a href="#root-dev">Section 17</a></strong> for the full root controllers &amp; models guide, including how to use subdirectories and how priority between root vs <code>application/models/</code> works.
			</div>
		</div>

		<!-- Routing -->
		<div class="doc-section" id="routing">
			<h2><span class="num">8</span> Routing</h2>
			<p>All routes live in <code>routes/web.php</code> at the project root. You never need to open <code>application/config/</code> to add or change a route.</p>
			<pre><code>$route['default_controller'] = 'welcome';

$route['about']           = 'pages/about';
$route['contact']         = 'pages/contact';

$route['blog']            = 'blog/index';
$route['blog/(:num)']     = 'blog/post/$1';
$route['blog/(:any)']     = 'blog/slug/$1';

// $route['404_override'] = 'errors/not_found';</code></pre>
			<p>Wildcards: <code>(:num)</code> matches numbers only, <code>(:any)</code> matches any string. Captured values become <code>$1</code>, <code>$2</code>, etc.</p>
			<div class="tip">
				<strong>Clean URLs already work.</strong> The <code>.htaccess</code> in the root already strips <code>index.php</code> from all URLs automatically.
			</div>
		</div>

		<!-- Database -->
		<div class="doc-section" id="database">
			<h2><span class="num">9</span> Database &amp; Query Builder</h2>
			<p>CI3's Query Builder makes database operations clean and safe:</p>
			<pre><code>// SELECT
$query = $this->db->get('users');               // SELECT * FROM users
$query = $this->db->get_where('users', ['id' => 1]);

// INSERT
$this->db->insert('users', ['name' => 'Uday', 'email' => 'u@example.com']);

// UPDATE
$this->db->where('id', 1)->update('users', ['name' => 'Updated']);

// DELETE
$this->db->where('id', 1)->delete('users');

// CHAINED QUERY
$users = $this->db
    ->select('id, name, email')
    ->where('active', 1)
    ->order_by('name', 'ASC')
    ->get('users')
    ->result();</code></pre>
		</div>

		<!-- Helpers & Libraries -->
		<div class="doc-section" id="helpers">
			<h2><span class="num">10</span> Helpers &amp; Libraries</h2>
			<h3>Loading CI3 built-in helpers</h3>
			<pre><code>$this->load->helper('url');       // site_url(), base_url(), redirect()
$this->load->helper('form');      // form_open(), form_input()
$this->load->helper('date');      // now(), unix_to_human()</code></pre>

			<h3>Useful built-in libraries</h3>
			<pre><code>$this->load->library('session');  // $this->session->set_userdata()
$this->load->library('form_validation');
$this->load->library('email');
$this->load->library('upload');</code></pre>

			<div class="tip">
				<strong>Auto-load tip:</strong> Add frequently used helpers/libraries to
				<code>application/config/autoload.php</code> so they're available in every controller
				without manual loading.
			</div>
		</div>

		<!-- Pagination Helper -->
		<div class="doc-section" id="pagination-helper">
			<h2><span class="num">11</span> Pagination Helper</h2>
			<p>
				Enable in <code>.env</code> — no other setup needed:
			</p>
			<pre><code>LOAD_PAGINATION_HELPER=true</code></pre>

			<h3>What it gives you</h3>
			<p>A single function <code>make_pagination()</code> that wraps CI3's pagination library with Bootstrap 5 markup pre-configured. It returns an array with everything you need.</p>

			<h3>In your controller</h3>
			<pre><code>&lt;?php
class Blog extends CI_Controller {

    public function index($offset = 0)
    {
        $per_page = 10;
        $total    = $this->db->count_all('posts');

        // Returns: links, offset, page, total_pages
        $pager = make_pagination($total, $per_page, site_url('blog'));

        $data['posts'] = $this->db
            ->limit($per_page, $pager['offset'])
            ->get('posts')
            ->result();

        $data['links']       = $pager['links'];
        $data['current_page'] = $pager['page'];
        $data['total_pages']  = $pager['total_pages'];

        $this->load->view('blog/index', $data);
    }
}</code></pre>

			<h3>In your view</h3>
			<pre><code>&lt;!-- Loop your results --&gt;
&lt;?php foreach ($posts as $post): ?&gt;
    &lt;h2&gt;&lt;?php echo $post->title; ?&gt;&lt;/h2&gt;
&lt;?php endforeach; ?&gt;

&lt;!-- Render Bootstrap pagination links --&gt;
&lt;?php echo $links; ?&gt;

&lt;!-- Optional: page info --&gt;
&lt;p&gt;Page &lt;?php echo $current_page; ?&gt; of &lt;?php echo $total_pages; ?&gt;&lt;/p&gt;</code></pre>

			<h3>Function signature</h3>
			<pre><code>make_pagination($total, $per_page, $base_url, $uri_seg = 3, $overrides = [])

// $total     — total number of records in your query
// $per_page  — how many records per page
// $base_url  — base URL for pagination links, e.g. site_url('blog')
// $uri_seg   — which URI segment holds the offset (default: 3)
// $overrides — any CI3 pagination config keys to override

// Returns array:
// [
//   'links'       => string,  // rendered HTML pagination nav
//   'offset'      => int,     // current offset (use in LIMIT query)
//   'page'        => int,     // current page number (1-based)
//   'total_pages' => int,     // total number of pages
// ]</code></pre>

			<h3>Custom styling</h3>
			<pre><code>// Pass overrides to swap Bootstrap classes or any CI3 pagination setting
$pager = make_pagination($total, 10, site_url('blog'), 3, [
    'num_links'     => 3,
    'full_tag_open' => '&lt;ul class="pagination pagination-sm"&gt;',
]);</code></pre>

			<div class="tip">
				<strong>Route tip:</strong> Add <code>$route['blog/(:num)'] = 'blog/index/$1';</code> in <code>routes/web.php</code> so pagination URLs like <code>/blog/20</code> work cleanly.
			</div>
		</div>

		<!-- Cart Helper -->
		<div class="doc-section" id="cart-helper">
			<h2><span class="num">12</span> Cart Helper</h2>
			<p>
				A session-based shopping cart. Enable in <code>.env</code> — requires <code>session</code> to be in <code>AUTOLOAD_LIBRARIES</code>:
			</p>
			<pre><code>LOAD_CART_HELPER=true
AUTOLOAD_LIBRARIES=session,...</code></pre>

			<h3>Quick reference</h3>
			<pre><code>cart_add($item)        // add or increment an item
cart_remove($id)       // remove item by ID
cart_update($id, $qty) // set quantity (0 removes the item)
cart_get()             // all items, keyed by ID
cart_has($id)          // true/false — is item in cart?
cart_total()           // float — sum of price * qty
cart_count()           // int   — total quantity across all items
cart_summary()         // ['items', 'count', 'total'] combined
cart_clear()           // empty the entire cart</code></pre>

			<h3>Adding to cart</h3>
			<p>Every item must have <code>id</code>, <code>name</code>, <code>price</code>, and <code>qty</code>. Any extra fields (image, size, colour) are stored as-is.</p>
			<pre><code>// In your controller (e.g. on a POST from "Add to Cart" button)
public function add()
{
    $item = [
        'id'    => $this->input->post('product_id'),
        'name'  => $this->input->post('product_name'),
        'price' => (float) $this->input->post('price'),
        'qty'   => (int)   $this->input->post('qty'),
        'image' => $this->input->post('image'),  // optional extra field
    ];

    if (cart_add($item)) {
        // success
    }
    redirect('cart');
}</code></pre>

			<h3>Displaying the cart</h3>
			<pre><code>// Controller
public function index()
{
    $data['cart'] = cart_summary(); // ['items', 'count', 'total']
    $this->load->view('cart/index', $data);
}

// View
&lt;?php foreach ($cart['items'] as $id =&gt; $item): ?&gt;
    &lt;tr&gt;
        &lt;td&gt;&lt;?php echo $item['name']; ?&gt;&lt;/td&gt;
        &lt;td&gt;&lt;?php echo $item['qty']; ?&gt;&lt;/td&gt;
        &lt;td&gt;$&lt;?php echo $item['price']; ?&gt;&lt;/td&gt;
        &lt;td&gt;$&lt;?php echo $item['price'] * $item['qty']; ?&gt;&lt;/td&gt;
    &lt;/tr&gt;
&lt;?php endforeach; ?&gt;

&lt;tfoot&gt;
    &lt;tr&gt;
        &lt;td colspan="3"&gt;Total&lt;/td&gt;
        &lt;td&gt;$&lt;?php echo $cart['total']; ?&gt;&lt;/td&gt;
    &lt;/tr&gt;
&lt;/tfoot&gt;</code></pre>

			<h3>Updating &amp; removing</h3>
			<pre><code>// Update quantity
cart_update($product_id, $new_qty);  // set qty to 0 to remove

// Remove one item
cart_remove($product_id);

// Empty the cart (e.g. after order placed)
cart_clear();</code></pre>

			<h3>Showing cart count in a nav badge</h3>
			<pre><code>&lt;!-- In any view, as long as cart helper is loaded --&gt;
&lt;a href="&lt;?php echo site_url('cart'); ?&gt;"&gt;
    Cart
    &lt;?php if (cart_count() &gt; 0): ?&gt;
        &lt;span class="badge"&gt;&lt;?php echo cart_count(); ?&gt;&lt;/span&gt;
    &lt;?php endif; ?&gt;
&lt;/a&gt;</code></pre>

			<div class="tip">
				<strong>Note:</strong> Cart data lives in the PHP session. It persists across pages until the session expires (<code>SESS_EXPIRATION</code> in <code>.env</code>) or <code>cart_clear()</code> is called.
			</div>
		</div>

		<!-- Views System -->
		<div class="doc-section" id="views-system">
			<h2><span class="num">14</span> Views System &amp; Auto-Includes</h2>
			<p>
				Instead of putting views inside <code>application/views/</code>, this template gives you a
				<code>views/</code> folder at the project root. Use <code>render()</code> instead of
				<code>$this->load->view()</code> — it automatically wraps your page with
				<code>head.php</code>, <code>header.php</code>, and <code>footer.php</code>.
			</p>

			<h3>Basic usage</h3>
			<pre><code>// Old CI3 way (still works for application/views/):
$this->load->view('my_page', $data);

// New way — loads from views/ with auto-includes:
render('home/index');
render('products/list', ['products' => $rows, 'page_title' => 'Products']);</code></pre>

			<h3>Create your first page</h3>
			<p>Create <code>views/home/index.php</code> — just write the content, no need for &lt;html&gt; or &lt;head&gt; tags:</p>
			<pre><code>&lt;!-- views/home/index.php --&gt;
&lt;h1&gt;Welcome, &lt;?php echo $name; ?&gt;&lt;/h1&gt;
&lt;p&gt;This is your home page.&lt;/p&gt;</code></pre>

			<p>In your controller:</p>
			<pre><code>public function index() {
    render('home/index', [
        'page_title' => 'Home',
        'name'       => 'Uday',
    ]);
}</code></pre>

			<h3>What renders automatically</h3>
			<pre><code>/* views/includes/head.php   */  &lt;!DOCTYPE html&gt;, Bootstrap 5 CSS, SweetAlert2 CSS, app.css
/* views/includes/header.php */  &lt;body&gt;, Bootstrap navbar (edit to add your links)
/*       YOUR VIEW           */  just your page content — no boilerplate needed
/* views/includes/footer.php */  Bootstrap 5 JS, SweetAlert2 JS, alert renderer, &lt;/body&gt;&lt;/html&gt;</code></pre>

			<h3>Turn off auto-includes per request</h3>
			<pre><code>// Disable all wrapping (e.g. for AJAX partial responses or API views):
putenv('AUTO_INCLUDE_HEAD=false');
putenv('AUTO_INCLUDE_HEADER=false');
putenv('AUTO_INCLUDE_FOOTER=false');
render('partials/product_card', $data);</code></pre>

			<h3>Page-specific CSS and JS</h3>
			<pre><code>render('products/list', [
    'page_title'   => 'Products',
    'page_styles'  => '&lt;link rel="stylesheet" href="' . base_url('assets/css/products.css') . '"&gt;',
    'page_scripts' => '&lt;script src="' . base_url('assets/js/filter.js') . '"&gt;&lt;/script&gt;',
]);</code></pre>

			<h3>Customising the navbar</h3>
			<p>Open <code>views/includes/header.php</code> and add your nav links in the <code>&lt;ul class="navbar-nav"&gt;</code> block. The brand name comes from <code>APP_NAME</code> in <code>.env</code>.</p>

			<div class="tip">
				<strong>Toggle auto-includes in .env:</strong><br>
				<code>AUTO_INCLUDE_HEAD=true</code> &nbsp;|&nbsp;
				<code>AUTO_INCLUDE_HEADER=true</code> &nbsp;|&nbsp;
				<code>AUTO_INCLUDE_FOOTER=true</code>
			</div>
		</div>

		<!-- Alerts -->
		<div class="doc-section" id="alerts">
			<h2><span class="num">15</span> Alerts &amp; Flash Messages</h2>
			<p>
				Call <code>set_alert()</code> before a redirect in your controller.
				The alert is stored in the session and rendered automatically by <code>footer.php</code> on the next page.
				No code needed in your views.
			</p>

			<h3>Usage in a controller</h3>
			<pre><code>// In any controller method, before redirect:
set_alert('success', 'Profile updated successfully!');
redirect('dashboard');

set_alert('error',   'Something went wrong. Please try again.');
set_alert('warning', 'Your session is about to expire.');
set_alert('info',    'Maintenance scheduled for Sunday.');

// With an optional title (shows above the message in SweetAlert2):
set_alert('success', 'Your order has been placed.', 'Order Confirmed!');</code></pre>

			<h3>Alert types</h3>
			<pre><code>success   // green  — action completed
error     // red    — something failed
warning   // yellow — needs attention
info      // blue   — informational
question  // grey   — for confirmations</code></pre>

			<h3>SweetAlert2 (default, USE_SWEETALERT=true)</h3>
			<p>Appears as a small toast in the top-right corner. Dismisses automatically after 4 seconds. Loaded from CDN — no npm install needed.</p>
			<pre><code>// Enable in .env:
USE_SWEETALERT=true</code></pre>
			<p>To customise the toast style, edit <code>views/alerts/sweetalert.php</code> — change <code>position</code>, <code>timer</code>, <code>toast</code>, or any other <a href="https://sweetalert2.github.io/" target="_blank">SweetAlert2 option</a>.</p>

			<h3>Bootstrap alerts (USE_SWEETALERT=false)</h3>
			<p>Falls back to a fixed-position Bootstrap dismissible alert. No extra library needed — uses Bootstrap 5 which is already loaded. Edit <code>views/alerts/custom.php</code> to change styles.</p>
			<pre><code>// Switch to Bootstrap alerts in .env:
USE_SWEETALERT=false</code></pre>

			<div class="tip">
				<strong>How it works:</strong> <code>set_alert()</code> saves 3 session flashdata keys
				(<code>alert_type</code>, <code>alert_message</code>, <code>alert_title</code>).
				<code>footer.php</code> reads them and includes the right alert file. Flash data is
				automatically cleared after being read — it only shows once.
			</div>
		</div>

		<!-- Modals & Popups -->
		<div class="doc-section" id="modals-popups">
			<h2><span class="num">16</span> Modals &amp; Popups</h2>

			<h3>Modals</h3>
			<p>
				Create modal files in <code>views/modals/</code>. Include them anywhere in a view using
				<code>modal()</code>. Bootstrap handles showing/hiding — no extra JS needed.
			</p>
			<pre><code>// 1. Create views/modals/delete_confirm.php
//    (copy from views/modals/example.php and customise)

// 2. In your view file, include the modal:
&lt;?php modal('delete_confirm'); ?&gt;

// 3. Trigger it with any element:
&lt;button data-bs-toggle="modal" data-bs-target="#deleteModal"&gt;Delete&lt;/button&gt;</code></pre>

			<p>Pass dynamic data into a modal (e.g. the item ID to delete):</p>
			<pre><code>// In your view:
&lt;?php modal('delete_confirm', ['item_id' => $product->id, 'item_name' => $product->name]); ?&gt;

// In views/modals/delete_confirm.php — $item_id and $item_name are available:
&lt;input type="hidden" name="id" value="&lt;?php echo $item_id; ?&gt;"&gt;
&lt;p&gt;Delete "&lt;?php echo html_escape($item_name); ?&gt;"?&lt;/p&gt;</code></pre>

			<h3>Popups</h3>
			<p>
				Create popup files in <code>views/popups/</code>. Include them with <code>popup()</code>.
				Each popup manages its own show/hide logic via JS.
				See <code>views/popups/example.php</code> for a ready-to-use newsletter popup with
				auto-show-once behaviour via <code>localStorage</code>.
			</p>
			<pre><code>// Include at the bottom of a view:
&lt;?php popup('newsletter'); ?&gt;

// Trigger manually from a button:
&lt;button onclick="document.getElementById('newsletterPopup').classList.add('show')"&gt;
    Subscribe
&lt;/button&gt;</code></pre>

			<div class="tip">
				<strong>Building custom modals:</strong> Copy <code>views/modals/example.php</code>, rename it,
				change the modal ID (<code>id="deleteModal"</code>) and the trigger button's
				<code>data-bs-target</code> to match. Bootstrap handles the open/close animation automatically.
			</div>
		</div>

		<!-- AI Tips -->
		<!-- Root Controllers & Models -->
		<div class="doc-section" id="root-dev">
			<h2><span class="num">17</span> Root Controllers &amp; Models</h2>
			<p>
				This template moves your everyday work to the project root.
				Instead of digging into <code>application/controllers/</code> and <code>application/models/</code>,
				you create files in <code>controllers/</code> and <code>models/</code> right at the top of the project.
				CI3 finds them automatically — no config changes needed.
			</p>

			<h3>Creating a controller</h3>
			<p>Create <code>controllers/Blog.php</code> (copy from <code>controllers/Example.php</code>):</p>
			<pre><code>&lt;?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog extends CI_Controller {

    public function index() {
        render('blog/index', ['page_title' => 'Blog']);
    }

    public function post($id = 0) {
        $this->load->model('Post_model');
        render('blog/post', [
            'page_title' => 'Post',
            'post'       => $this->Post_model->get($id),
        ]);
    }
}</code></pre>
			<p>URL: <code>/blog</code> and <code>/blog/post/5</code></p>

			<h3>Creating a model</h3>
			<p>Create <code>models/Post_model.php</code> (copy from <code>models/Example_model.php</code>):</p>
			<pre><code>&lt;?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Post_model extends CI_Model {

    protected $table = 'posts';

    public function get_all() {
        return $this->db->get($this->table)->result();
    }

    public function get($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function insert(array $data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, array $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }
}</code></pre>
			<p>Load in a controller: <code>$this->load->model('Post_model');</code></p>

			<h3>Sub-directory controllers</h3>
			<p>Group controllers in subdirectories — works exactly as CI3 expects:</p>
			<pre><code>controllers/
├── Blog.php          → /blog/...
├── Home.php          → /home/...
└── admin/
    └── Dashboard.php → /admin/dashboard/...</code></pre>

			<h3>Priority: root vs application/</h3>
			<ul>
				<li><strong>Controllers:</strong> If a file exists in both <code>controllers/</code> <em>and</em> <code>application/controllers/</code>, the <code>application/controllers/</code> version wins. Root controllers are only used when there is no match in <code>application/controllers/</code>.</li>
				<li><strong>Models:</strong> If a file exists in both <code>models/</code> <em>and</em> <code>application/models/</code>, the root <code>models/</code> version wins (it is loaded first via CI3 package paths).</li>
				<li>The built-in <code>application/controllers/Welcome.php</code> (this welcome page) continues to work without any changes.</li>
			</ul>

			<h3>How it works (under the hood)</h3>
			<ul>
				<li>
					<strong>Controllers</strong> — <code>application/core/MY_Router.php</code> extends CI3's Router.
					When a request comes in, it first checks the root <code>controllers/</code> folder.
					If found (and not in <code>application/controllers/</code>), it uses PHP's relative-path resolution
					(<code>../../controllers/</code> from <code>APPPATH/controllers/</code>) so CI3's normal include
					mechanism resolves to the correct absolute file path.
				</li>
				<li>
					<strong>Models</strong> — <code>application/config/autoload.php</code> adds the project root
					(<code>FCPATH</code>) as a CI3 package path. This makes <code>$this->load->model()</code>
					search <code>models/</code> at the root before <code>application/models/</code>.
				</li>
			</ul>

			<div class="tip">
				<strong>Tip for AI prompts:</strong> You can now tell AI tools:
				<em>"Create a controller at <code>controllers/Products.php</code> and a model at <code>models/Product_model.php</code> for a product listing page."</em>
				The paths are short and unambiguous — no <code>application/</code> confusion.
			</div>

			<div class="warn">
				<strong>Note:</strong> Both folders have a <code>.htaccess</code> file that blocks direct browser access.
				Do not delete it.
			</div>
		</div>

		<div class="doc-section" id="ai-tips">
			<h2><span class="num">13</span> Using AI Tools with This Template</h2>
			<p>
				This template was built with AI-assisted development in mind. Here's how to get the most
				out of tools like Claude, ChatGPT, or Copilot when working with it:
			</p>
			<ul>
				<li><strong>Give AI the structure, not the boilerplate.</strong> Because the base setup is already done, you can tell AI: "Create a CI3 controller called <code>Products</code> with CRUD methods" and it will give you production-ready code that fits right in.</li>
				<li><strong>Use file paths in your prompts.</strong> Instead of pasting entire files, reference them: "In <code>application/controllers/Products.php</code>, add a method that..." — this saves tokens.</li>
				<li><strong>One feature at a time.</strong> Keep prompts focused on a single controller, model, or view. Small, targeted prompts produce better code than large ambiguous ones.</li>
				<li><strong>Tell AI your CI3 version.</strong> Always mention "CodeIgniter 3" (not 4) in your prompts. CI3 and CI4 have very different syntax.</li>
				<li><strong>Use this readme as context.</strong> Paste the relevant section of this doc into your prompt so the AI understands your project structure before writing code.</li>
			</ul>
			<div class="tip">
				<strong>Template prompt you can reuse:</strong><br><br>
				<em>"I'm using CodeIgniter 3 (not CI4). My folder structure:
				controllers in <code>controllers/</code> (project root),
				models in <code>models/</code> (project root),
				views in <code>views/</code> (project root, loaded with <code>render()</code> not <code>$this-&gt;load-&gt;view()</code>),
				routes in <code>routes/web.php</code>.
				Please create a [controller/model/view] for [feature]."</em>
			</div>
		</div>

	</article>

</div>

<footer>
	Built with &#x2764;&#xFE0F; by <strong>Uday Sharma</strong> &nbsp;·&nbsp;
	<a href="<?php echo site_url('/'); ?>">Back to Home</a> &nbsp;·&nbsp;
	<a href="https://codeigniter.com/userguide3/" target="_blank">CI3 Official Docs</a>
</footer>

</body>
</html>
