#!/bin/sh
 
set -eu 

echo "Start Docker --------------------------------------"
docker-compose up -d
 
echo "Preparing Wordmove --------------------------------"
docker exec -w /var/www/html/webapp/ -it willtec_wordpress /tmp/bind/script/wp-cli/initial-setting.sh