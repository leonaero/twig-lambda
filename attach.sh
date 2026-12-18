#!/bin/bash

docker build -t twig-lambda-php-cli .

echo ""
echo "exit with ctrl+d"
docker run --rm -it --user www-data -v "$(pwd):/var/www/html" --entrypoint bash twig-lambda-php-cli
