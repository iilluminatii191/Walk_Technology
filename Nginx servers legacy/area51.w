server {
        listen 80;
        listen [::]:80;

        location ~ \.php$ {
          fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
          include fastcgi_params;
          fastcgi_pass 127.0.0.1:9074;
          fastcgi_split_path_info ^(.+\.php)(/.+)$;
        }

        root /Users/alexssander/Desktop/Walk_Dev/phpmyadmin;
        index index.php index.html index.htm index.nginx-debian.html;

        server_name area51.w;

        location / {
                try_files $uri $uri/ =404;
        }
}