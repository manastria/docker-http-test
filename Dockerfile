FROM php:8.2-fpm-alpine

# Installer nginx
RUN apk add --no-cache nginx

# Créer les répertoires nécessaires
RUN mkdir -p /var/www/html /run/nginx

# Script de démarrage pour lancer nginx et php-fpm
RUN echo '#!/bin/sh' > /start.sh && \
    echo 'php-fpm -D' >> /start.sh && \
    echo 'nginx -g "daemon off;"' >> /start.sh && \
    chmod +x /start.sh

WORKDIR /var/www/html

EXPOSE 80 443

CMD ["/start.sh"]
