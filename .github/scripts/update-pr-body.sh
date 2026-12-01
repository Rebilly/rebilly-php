#!/usr/bin/env bash
# Prints the body of the client update pull request: fixed text, then the
# operations that the new client adds and removes.
#
# Usage: update-pr-body.sh <base client.php> <new client.php>
#
# It only reads the two files as text. It does not run them.
set -euo pipefail
export LC_ALL=C

base="$1"
new="$2"
max_listed=200

# The operations are the public methods of `class Client`. An operation with
# declared response headers also has a `...WithHeaders` method, which is not listed.
operations() {
  awk '
    /^class Client$/ { in_client = 1; next }
    in_client && /^}/ { in_client = 0 }
    in_client && match($0, /^    public function [A-Za-z_][A-Za-z0-9_]*\(/) {
      name = substr($0, 21, RLENGTH - 21)
      if (name != "__construct" && name !~ /WithHeaders$/) print name
    }
  ' "$1" | sort -u
}

list() {
  local title="$1" names="$2" count
  count=$(printf '%s' "${names}" | grep -c . || true)
  [[ "${count}" -eq 0 ]] && return 0
  printf '\n## %s (%s)\n\n' "${title}" "${count}"
  # The backticks are Markdown, not a command substitution.
  # shellcheck disable=SC2016
  printf '%s\n' "${names}" | head -n "${max_listed}" | sed 's/.*/- `&`/'
  if [[ "${count}" -gt "${max_listed}" ]]; then
    printf -- '- and %s more\n' "$((count - max_listed))"
  fi
}

base_operations=$(operations "${base}")
new_operations=$(operations "${new}")
if [[ -z "${new_operations}" ]]; then
  echo "No operations found in ${new}. Is it the generated client?" >&2
  exit 1
fi

added=$(comm -13 <(printf '%s\n' "${base_operations}") <(printf '%s\n' "${new_operations}"))
removed=$(comm -23 <(printf '%s\n' "${base_operations}") <(printf '%s\n' "${new_operations}"))

cat <<'EOF'
This pull request updates `src/client.php`, the client generated from the [Rebilly API definitions](https://github.com/Rebilly/api-definitions).

Do not push fixes to this branch: the next update overwrites it.
EOF

list "Operations added" "${added}"
list "Operations removed" "${removed}"

if [[ -z "${added}" && -z "${removed}" ]]; then
  printf '\nNo operations were added or removed. The change is in models, parameters, or the runtime.\n'
fi
