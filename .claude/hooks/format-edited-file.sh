#!/usr/bin/env bash
#
# format-edited-file.sh
# Hook de Claude Code (PostToolUse): formatea el archivo que Claude acaba de editar.
#   - .php             -> Pint
#   - .js, .vue, .css  -> Prettier
# Uso: Claude Code lo ejecuta solo y le pasa por stdin un JSON con tool_input.file_path.
# Requiere: php (para leer el JSON y correr Pint) y node_modules instalado (para Prettier).
# Nunca bloquea a Claude: si algo falla, avisa por stderr y termina con 0.

# Modo estricto: corta ante errores, variables no definidas y fallos dentro de pipes.
set -euo pipefail
IFS=$'\n\t'

PROJECT_DIR="${CLAUDE_PROJECT_DIR:-$(pwd)}"

log() {
  echo "[format-hook] $*" >&2
}

# Lee el JSON del hook desde stdin y devuelve la ruta del archivo editado (o vacío).
read_edited_file_path() {
  php -r '
    $input = json_decode(stream_get_contents(STDIN), true);
    echo $input["tool_input"]["file_path"] ?? "";
  '
}

format_php_file() {
  local file_path="$1"
  "$PROJECT_DIR/vendor/bin/pint" --quiet "$file_path" \
    || log "Pint no pudo formatear $file_path"
}

format_frontend_file() {
  local file_path="$1"
  "$PROJECT_DIR/node_modules/.bin/prettier" --write --log-level warn "$file_path" \
    || log "Prettier no pudo formatear $file_path"
}

main() {
  if ! command -v php >/dev/null 2>&1; then
    log "php no está en el PATH; no se formatea nada."
    exit 0
  fi

  local file_path
  file_path="$(read_edited_file_path)"

  if [[ -z "$file_path" || ! -f "$file_path" ]]; then
    exit 0
  fi

  case "$file_path" in
    *.php)
      format_php_file "$file_path"
      ;;
    *.js | *.vue | *.css)
      format_frontend_file "$file_path"
      ;;
    *)
      # Otros tipos de archivo (Markdown, JSON, etc.) no se tocan.
      ;;
  esac

  exit 0
}

main "$@"
