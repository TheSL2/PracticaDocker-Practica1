#!/bin/bash

mkdir -p docker/secrets

openssl rand -base64 18 | tr -d '/+' | cut -c1-24 > docker/secrets/db_password.txt

echo "base64:$(openssl rand -base64 32)" > docker/secrets/app_key.txt

echo "¡Secreto db_password.txt generado con éxito!"
echo "¡Secreto app_key.txt generado con éxito!"
