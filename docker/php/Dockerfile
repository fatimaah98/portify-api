FROM php:8.4-fpm

WORKDIR /var/www

RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    supervisor \
    cron

RUN apt-get clean && rm -rf /var/lib/apt/lists/*
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd fileinfo
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN useradd -G www-data,root -u 1000 -d /home/deploy deploy
RUN mkdir -p /home/deploy/.composer && chown -R deploy:deploy /home/deploy
COPY --chown=deploy:www-data . /var/www
USER deploy
EXPOSE 9000
CMD ["php-fpm"]
