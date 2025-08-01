server {
	listen 80;
	listen [::]:80;
	rewrite ^(.*) https://www.betacsbx.cl$1 permanent;

	server_name betacsbx.cl www.betacsbx.cl;
}

server {
        #listen 80;
        #listen [::]:80;

	listen 443 ssl;
	#listen [::]:443;

	location ~ \.php$ {
	  fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
	  include fastcgi_params;
	  fastcgi_pass 127.0.0.1:9074;
	  fastcgi_split_path_info ^(.+\.php)(/.+)$;
	}

        root /Users/alexssander/Desktop/Sandbox/betacsbx.cl;
        index index.html index.php index.htm index.nginx-debian.html;

        server_name betacsbx.cl www.betacsbx.cl;

        location / {
                try_files $uri $uri/ =404;
        }

        ssl_certificate      /Users/alexssander/Desktop/Walk_Dev/certs/walkcl.crt;
        ssl_certificate_key  /Users/alexssander/Desktop/Walk_Dev/certs/walkcl.key;
        ssl_ciphers          HIGH:!aNULL:!MD5;
}