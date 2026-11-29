#!/bin/sh

CONTAINER_ALREADY_STARTED="ICC_CONTAINER_ALREADY_STARTED"
# Check if the container has already been started
if [ ! -e $CONTAINER_ALREADY_STARTED ]; then
    touch $CONTAINER_ALREADY_STARTED
    echo "-- First container startup --"

    # Clear cache
    php bin/console cache:clear

    # Migrate database
    php bin/console doctrine:migrations:migrate --no-interaction -v

    # Run app setup
    php bin/console app:setup
fi

# Check if the SAML certificate does not exist
if [ ! -f /app/saml/sp.crt ] || [ ! -f /app/saml/sp.key ]; then
    echo "Creating SAML certificate..."

    # Create SAML certificate
    php bin/console app:create-certificate --type saml --no-interaction
fi

# Start FrankenPHP
/usr/local/bin/frankenphp run --config /etc/caddy/Caddyfile
