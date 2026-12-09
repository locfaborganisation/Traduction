#!/bin/sh
set -eu

# Migrations et import du vocabulaire (idempotents) avant de servir le trafic.
if [ "${SKIP_BOOTSTRAP:-0}" != "1" ]; then
    mkdir -p "${AUDIO_STORAGE_DIR:-/app/var/audio}"
    php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration
    php bin/console app:vocabulary:import
fi

exec "$@"
