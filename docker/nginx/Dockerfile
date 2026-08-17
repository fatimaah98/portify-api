FROM nginx:1.27-alpine

WORKDIR /var/www

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY public /var/www/public

RUN mkdir -p /var/www/storage/app/public \
    && rm -f /var/www/public/storage \
    && ln -s /var/www/storage/app/public /var/www/public/storage
