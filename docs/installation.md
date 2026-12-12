# Installation

Installation Example

1. Create Directory and clone the reposetory

```
# Create Directory
mkdir -p /var/www
cd /var/www

# Clone reposetory
git clone https://github.com/marc-go/advanced_guestbook.git
mv advanced_guestbook gb

# Set permissions
chown www-data .
chmod 744 .
```

2. Write Webserver Config

**Apache Example**
```
<VirtualHost *:80>
    Alias /api /var/www/gb/api

    ServerName gb.example.com
    ServerAlias gb.example.com
    DocumentRoot /var/www/gb/public

    <Directory /var/www/gb/*>
        Options FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/gb_error.log
    CustomLog ${APACHE_LOG_DIR}/gb_access.log combined
</VirtualHost>
```

**Nginx Example**

```
server {
	listen 80;
	server_name gb.example.com;

	root /var/www/gb/public;

	index index.php index.html;

	access_log /var/log/nginx/gb_access.log;
	error_log  /var/log/nginx/gb_error.log;

	location /api/ {
		alias /var/www/gb/api/;

		location ~ \.php$ {
			# Insert here your PHP Config
		}

	}

	location / {
		try_files $uri $uri/ /index.php?$query_string;
	}

	location ~ \.php$ {
		# Insert here you PHP Config
	}
}
```

3. Restart your webserver

```
# Apache
systemctl restart apache2

# Nginx
systemctl restart nginx
```

4. Open your configurated domain in your browser and follow the steps from the setup wizard.