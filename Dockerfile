FROM 192.168.1.205/images-base/php-base:8.3.12-apache as base

# Copy Supervisor configurationnnn
COPY ./scripts/supervisor_worker.conf /etc/supervisor/conf.d/worker.conf

# Copy Composer and start script
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
COPY ./scripts/start.sh /start.sh
RUN chmod 755 /start.sh && chmod u+x /start.sh && chmod a+x /start.sh
RUN docker-php-ext-install pcntl
# Set working directory and environment variables
WORKDIR /var/www/html
# Define build arguments
ARG APP_ROLE_SUPER_ADMIN
ARG VITE_APP_ROLE_SUPER_ADMIN
ARG VITE_REVERB_APP_KEY
ARG VITE_REVERB_HOST
ARG VITE_REVERB_PORT
ARG VITE_REVERB_SCHEME
ARG REVERB_HOST
ARG MONGO_DB_HOST
ARG MONGO_DB_PORT
ARG MONGO_DB_DATABASE
ARG MONGO_DB_USERNAME
ARG MONGO_DB_PASSWORD
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public \
    TZ='Asia/Ho_Chi_Minh' \
    APACHE_RUN_USER=www-data \
    APP_ROLE_SUPER_ADMIN=$APP_ROLE_SUPER_ADMIN \
    VITE_APP_ROLE_SUPER_ADMIN=$VITE_APP_ROLE_SUPER_ADMIN \
    VITE_REVERB_APP_KEY=$VITE_REVERB_APP_KEY \
    VITE_REVERB_HOST=$VITE_REVERB_HOST \
    VITE_REVERB_PORT=$VITE_REVERB_PORT \
    VITE_REVERB_SCHEME=$VITE_REVERB_SCHEME \
    REVERB_HOST=$REVERB_HOST \
    MONGO_DB_HOST=$MONGO_DB_HOST \
    MONGO_DB_PORT=$MONGO_DB_PORT \
    MONGO_DB_DATABASE=$MONGO_DB_DATABASE \
    MONGO_DB_USERNAME=$MONGO_DB_USERNAME \
    MONGO_DB_PASSWORD=$MONGO_DB_PASSWORD

RUN echo "The value of REVERB_HOST is: ${REVERB_HOST}"
# Set permissions and install dependencies
RUN chown -R www-data:www-data /var/www
COPY --chown=www-data:www-data . /var/www/html
RUN composer install
RUN php artisan storage:link

RUN npm install
RUN npm run build

# Expose ports
#EXPOSE 80 9001
EXPOSE 80 9001 8080
# Start Supervisor and Apache
CMD ["/start.sh"]
