<?php
use function Cornerstone\escape;
$title = 'Put your little site online.';
$docPath = '/docs/hosting';
require __DIR__ . '/../../partials/docs-header.php';
?>
<p class="lede">A PHP host is enough to get started. No database or frontend build step is required.</p>
<h2>The important part: the web root.</h2>
<p>Upload the complete project, including <code>src/</code> and <code>autoload.php</code>, and point the site’s document root at <code>public/</code>. Keep <code>pages/</code>, <code>partials/</code>, and configuration outside it. Don’t make the whole project publicly accessible.</p>
<h2>Apache</h2>
<p>The download includes <code>public/.htaccess</code>. Enable <code>mod_rewrite</code> and allow its FileInfo, Indexes, Options, and AuthConfig directives (or use <code>AllowOverride All</code> for this directory). The rules send page requests to <code>public/index.php</code> and leave assets alone. Directory listing and content negotiation are disabled.</p>
<h2>Nginx</h2>
<p>This is a starting server configuration. Replace the domain, project path, and PHP-FPM socket with your host’s values. Add your host’s TLS configuration separately.</p>
<pre tabindex="0"><code>server {
    listen 80;
    server_name example.com;
    root /srv/my-site/public;

    location /assets/ {
        location ~* \.(php[0-9]?|phtml|phar)$ { deny all; }
        try_files $uri =404;
    }

    location / {
        rewrite ^ /index.php last;
    }

    location = /index.php {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root/index.php;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }
}</code></pre>
<h2>HTTPS and the hostname.</h2>
<p>Use your host’s certificate setup and redirect HTTP to HTTPS there. Choose either <code>www</code> or the bare domain and redirect the other at the server. Cornerstone doesn’t guess the public hostname from forwarded headers. Your server should reject unconfigured hosts.</p>
<h2>A subdirectory instead?</h2>
<p>Set <code>'base_path' =&gt; '/my-site'</code> in <code>config.php</code>, mount only <code>public/</code> at that path, and adapt the server’s front-controller location. Use <code>$site->url('/about')</code> for links and assets. Simply moving the entire project into a public subfolder is not safe.</p>
<h2>Errors stay useful, and private.</h2>
<p>Production errors show a short 500 page and write details to PHP’s error log. To see details locally, create <code>config.local.php</code> containing <code>&lt;?php return ['debug' =&gt; true];</code>. That file is ignored by Git and excluded from the download. Never enable debug output on a public site.</p>
<p>The starter needs PHP 8.3 or newer. Serve static files from <code>public/assets/</code>; don’t put executable PHP there. The development server is for local use only.</p>
<h2>Coming from the old Cornerstone?</h2>
<p>This is a breaking rewrite. Move content from controller/Smarty pairs into plain PHP pages, replace template inheritance with includes, and keep your old URL list to check redirects. Models, migrations, Smarty, and the old application API are not included.</p>
<?php require __DIR__ . '/../../partials/docs-footer.php'; ?>
