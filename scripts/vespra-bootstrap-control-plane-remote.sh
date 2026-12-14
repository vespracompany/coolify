#!/usr/bin/env bash
# Run on a machine authenticated as vespracompany (personal PAT with repo create).
# Agents cannot create this remote (GitHub App: Rate Limit / no create).
set -euo pipefail
OWNER="${VESPRACOMPANY_OWNER:-Vespra-Company}"
NAME="${VESPRACOMPANY_CP_REPO:-vespra-control-plane}"
SRC="${1:-}"

if ! command -v gh >/dev/null; then
  echo "need gh" >&2
  exit 1
fi

if gh repo view "$OWNER/$NAME" >/dev/null 2>&1; then
  echo "already exists: https://github.com/$OWNER/$NAME"
else
  gh repo create "$OWNER/$NAME" --public --description "Vespra DevOps control plane (Go API + React)" --confirm
fi

if [[ -n "$SRC" && -d "$SRC" ]]; then
  tmp=$(mktemp -d)
  trap 'rm -rf "$tmp"' EXIT
  cp -a "$SRC"/. "$tmp"/
  cd "$tmp"
  git init -b main
  git add -A
  git commit -m "Initial Vespra control plane scaffold"
  git remote add origin "https://github.com/$OWNER/$NAME.git"
  git push -u origin main
  echo "pushed scaffold to https://github.com/$OWNER/$NAME"
else
  echo "Empty remote ready. Push scaffold with:"
  echo "  $0 /path/to/vespra-control-plane-scaffold"
fi
