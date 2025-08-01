server {
	listen 80;
	listen [::]:80;
	rewrite ^(.*) https://www.walktechnology.com$1 permanent;

	server_name walktechnology.com www.walktechnology.com;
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

        root /Users/alexssander/Desktop/Walk_Dev/walktechnology.com;
        index index.html index.php index.htm index.nginx-debian.html;

        server_name walktechnology.com www.walktechnology.com;

        location / {
                try_files $uri $uri/ =404;
        }

        ssl_certificate      /Users/alexssander/Desktop/Walk_Dev/certs/walkcom.crt;
        ssl_certificate_key  /Users/alexssander/Desktop/Walk_Dev/certs/walkcom.key;
        ssl_ciphers          HIGH:!aNULL:!MD5;
}
