#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
EXT="$ROOT/extensions"
OUT="$ROOT/packages"
TMP="$ROOT/.build"

rm -rf "$OUT" "$TMP"
mkdir -p "$OUT" "$TMP"

build_component() {
  local name="$1"
  local src="$EXT/$name"
  local stage="$TMP/$name"

  rm -rf "$stage"
  cp -R "$src/." "$stage"
  (cd "$stage" && zip -qr "$OUT/${name}.zip" .)
}

build_module() {
  local name="$1"
  local src="$EXT/$name"
  local stage="$TMP/$name"

  rm -rf "$stage"
  cp -R "$src/." "$stage"
  (cd "$stage" && zip -qr "$OUT/${name}.zip" .)
}

build_plugin() {
  local source_dir="$1"
  local element="$2"
  local src="$EXT/$source_dir"
  local stage="$TMP/$element"

  rm -rf "$stage"
  mkdir -p "$stage"
  cp -R "$src/services" "$src/src" "$src/language" "$stage/"
  cp "$src/${source_dir}.xml" "$stage/${element}.xml"

  (cd "$stage" && zip -qr "$OUT/${source_dir}.zip" .)
}

# Components
build_component com_greeting
build_component com_notes
build_component com_faq
build_component com_team
build_component com_events
build_component com_portfolio

# Modules
build_module mod_greeting
build_module mod_clock
build_module mod_banner
build_module mod_quote
build_module mod_social
build_module mod_contact

# Plugins
build_plugin plg_system_mpcdemo mpcdemo
build_plugin plg_content_mpcdemo mpcdemo
build_plugin plg_system_mpctimestamp mpctimestamp
build_plugin plg_content_mpcreadtime mpcreadtime
build_plugin plg_system_mpcsecurity mpcsecurity
build_plugin plg_content_mpchighlight mpchighlight

echo "Built packages in $OUT:"
ls -1 "$OUT"
