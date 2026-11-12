# Demoseb

## npm

npm install -D vite laravel-vite-plugin sass @popperjs/core vite-plugin-static-copy
npm install jquery fontawesome-free bootstrap daterangepicker jquery.scrollto

## composer

composer require seblhaire/autocompleter seblhaire/bootstrappaginator seblhaire/daterangepickerhelper seblhaire/formsbootstrap seblhaire/menuandtabutils seblhaire/tablebuilder seblhaire/tagsinput seblhaire/uploader


connecxion db mysql, 


archives

docker ps
docker cp demoseb.2024-01-24.1706115556.sql  f00d03da0862:/data.sql

 sail exec  mariadb mariadb demoseb -u seb -p 

 source data.sql

  sail exec laravel.test  bash


docker compose down -v

 sail exec mysql mysql -u sail -p
