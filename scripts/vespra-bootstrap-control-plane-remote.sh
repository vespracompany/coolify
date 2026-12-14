#!/usr/bin/env bash
# Run on a machine authenticated as a Vespra-Company org member (personal PAT).
# Cloud agents: Cursor GitHub App is not installed on Vespra-Company, so they
# cannot clone/push this private remote (404). Install the App on the org or
# push from a laptop with this script.
set -euo pipefail
OWNER="${VESPRACOMPANY_OWNER:-Vespra-Company}"
NAME="${VESPRACOMPANY_CP_REPO:-vespra-control-plane}"
SRC="${1:-}"
VISIBILITY="${VESPRACOMPANY_CP_VISIBILITY:-private}"

if ! command -v gh >/dev/null; then
    echo "need gh" >&2
    exit 1
fi

if gh repo view "$OWNER/$NAME" >/dev/null 2>&1; then
  echo "already exists: https://github.com/$OWNER/$NAME"
else
  gh repo create "$OWNER/$NAME" "--$VISIBILITY" --description "Vespra DevOps control plane (Go API + React)" --confirm
fi

if [[ -n "$SRC" && -d "$SRC" ]]; then
  tmp=$(mktemp -d)
  trap 'rm -rf "$tmp"' EXIT
  cp -a "$SRC"/. "$tmp"/
  cd "$tmp"
  if [[ ! -d .git ]]; then
    git init -b main
    git add -A
    git -c user.email="${GIT_AUTHOR_EMAIL:-agent@vespra.local}" \
        -c user.name="${GIT_AUTHOR_NAME:-Vespra Agent}" \
        commit -m "Initial Vespra control plane scaffold"
  fi
  git remote remove origin 2>/dev/null || true
  git remote add origin "https://github.com/$OWNER/$NAME.git"
  # Empty remote: push main. Non-empty: refuse unless FORCE_PUSH=1.
  if gh api "repos/$OWNER/$NAME" --jq '.size' | grep -qx '0'; then
    git push -u origin HEAD:main
  elif [[ "${FORCE_PUSH:-}" == "1" ]]; then
    git push --force -u origin HEAD:main
  else
    echo "remote already has commits; set FORCE_PUSH=1 to overwrite, or push a branch manually" >&2
    exit 1
  fi
  echo "pushed scaffold to https://github.com/$OWNER/$NAME"
else
  echo "Empty remote ready. Push scaffold with:"
  echo "  $0 /path/to/vespra-control-plane-scaffold"
fi
