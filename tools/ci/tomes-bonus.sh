#!/bin/sh
# Parcours de bout en bout « tomes bonus » (14+, 14++, 16,5) sur le WordPress local : prépare une
# œuvre (tools/ci/tomes-bonus.php), sert le site avec le serveur intégré de PHP, lance
# tools/ci/tomes-bonus.js (Playwright, Chromium), puis arrête le serveur.
#
#   tools/ci/tomes-bonus.sh [--port 8104] [--captures DOSSIER]
#
# Prérequis : . <dossier>/env.sh (YUME_WP_PATH, WP_CLI), YUME_ENV choisi (défaut : tomes-bonus,
# base distincte créée au besoin), Node 18+ et Playwright. Met à jour home et siteurl de la base.
set -eu
RACINE=$(cd "$(dirname "$0")/../.." && pwd)
: "${YUME_WP_PATH:?Définir YUME_WP_PATH (. <dossier>/env.sh, voir tools/localenv/README.md)}"
: "${YUME_ENV:=tomes-bonus}"
export YUME_ENV YUME_WP_PATH

PORT=8104
if [ "${1:-}" = "--port" ]; then
	PORT=${2:?valeur manquante pour --port}
	shift 2
fi
case "$PORT" in
	'' | *[!0-9]*) echo "[tomes-bonus] port invalide : $PORT" >&2; exit 2 ;;
esac
ADRESSE="http://127.0.0.1:$PORT"
TRAVAIL=$(mktemp -d "${TMPDIR:-/tmp}/yume-tomes-bonus-XXXXXX")
JOURNAL="$TRAVAIL/serveur.log"

"$RACINE/tools/localenv/wp.sh" option update home "$ADRESSE" >/dev/null
"$RACINE/tools/localenv/wp.sh" option update siteurl "$ADRESSE" >/dev/null
PREPARATION=$("$RACINE/tools/localenv/wp.sh" eval-file "$RACINE/tools/ci/tomes-bonus.php" | tail -n 1)

"${PHP:-php}" -d memory_limit=512M -d upload_max_filesize=64M -d post_max_size=66M -S "127.0.0.1:$PORT" -t "$YUME_WP_PATH" "$RACINE/tools/localenv/router.php" >"$JOURNAL" 2>&1 &
SERVEUR=$!
trap 'kill "$SERVEUR" 2>/dev/null || true; rm -rf "$TRAVAIL"' EXIT INT TERM

i=0
until curl -fs -o /dev/null "$ADRESSE/"; do
	i=$((i + 1))
	if [ "$i" -ge 60 ] || ! kill -0 "$SERVEUR" 2>/dev/null; then
		echo "[tomes-bonus] le site ne répond pas sur $ADRESSE" >&2
		cat "$JOURNAL" >&2 || true
		exit 2
	fi
	sleep 1
done
echo "[tomes-bonus] $ADRESSE (base « $YUME_ENV »)"

statut=0
node "$RACINE/tools/ci/tomes-bonus.js" --base "$ADRESSE" --preparation "$PREPARATION" --docx "$RACINE/tools/fixtures/regles.docx" "$@" || statut=$?
if [ "$statut" -ne 0 ]; then
	tail -n 20 "$JOURNAL" >&2 || true
fi
exit "$statut"
