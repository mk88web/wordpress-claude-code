#!/usr/bin/env bash
# Claude Code passa qui, in JSON, il comando che sta per eseguire
comando=$(jq -r '.tool_input.command // empty')

if [[ "$comando" == *"git push"* ]]; then
  # Push forzati: bloccati sempre, in qualunque forma
  forzato='(--force|[[:space:]]-[[:alpha:]]*f[[:alpha:]]*([[:space:]]|$))'
  if [[ "$comando" =~ $forzato ]]; then
    echo "Push forzato bloccato dalle regole del progetto." >&2
    exit 2
  fi
  cd "$CLAUDE_PROJECT_DIR"
  bash scripts/check.sh >&2 || exit 2   # exit 2 = push bloccato
fi

exit 0
