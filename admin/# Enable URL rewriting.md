# Enable URL rewriting
RewriteEngine On

# Redirect to HTTPS (optional - uncomment if needed)
# RewriteCond %{HTTPS} off
# RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Prevent directory listing
Options -Indexes

# Set default character encoding
AddDefaultCharset UTF-8

# Protect config files
<FilesMatch "^\.">
    Order allow,deny
    Deny from all
</FilesMatch>

# Protect database folder
<IfModule mod_rewrite.c>
    RewriteRule ^database/ - [F,L]
    RewriteRule ^config/ - [F,L]
</IfModule>

# PHP settings (if allowed)
<IfModule mod_php.c>
    php_value session.cookie_httponly 1
    php_value session.use_only_cookies 1
</IfModule>

# Error pages
ErrorDocument 404 /index.php
ErrorDocument 403 /index.php
