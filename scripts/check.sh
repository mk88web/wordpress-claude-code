#!/usr/bin/env bash
set -euo pipefail

echo "→ Sintassi PHP"
errori=0
while IFS= read -r -d '' file; do
  php -l "$file" > /dev/null 2>&1 || { php -l "$file" || true; errori=1; }
done < <(find . -name "*.php" -not -path "./vendor/*" -not -path "./node_modules/*" -print0)
[ "$errori" -eq 0 ] || exit 1

echo "→ theme.json valido"
php -r 'json_decode(file_get_contents("theme.json"), false, 512, JSON_THROW_ON_ERROR);'

echo "→ Nessuna credenziale nel codice"
if grep -rInE "(password|secret|api_key)[[:space:]]*[:=]" --include="*.php" . ; then
  echo "Possibile credenziale trovata: controlla prima di pubblicare" >&2
  exit 1
fi

echo "→ Build del CSS con Tailwind"
npm run --silent build

echo "✓ Tutto in ordine"
