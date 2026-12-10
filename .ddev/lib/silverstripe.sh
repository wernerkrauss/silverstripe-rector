# shellcheck shell=bash
# Shared helpers for the ddev-silverstripe-tools commands.
# Sourced by the scripts in commands/web/ via:
#   source "${BASH_SOURCE[0]%/*}/../../lib/silverstripe.sh"
# (resolves to .ddev/lib/silverstripe.sh inside a DDEV project).

# Echoes the installed silverstripe/framework version (e.g. "6.0.1").
# Echoes nothing when composer, jq or the framework package is unavailable.
ss_framework_version() {
  composer show silverstripe/framework --format=json 2>/dev/null \
    | jq -r '.versions[0] // empty' 2>/dev/null || true
}

# Echoes the major version of the installed silverstripe/framework (e.g. "6").
# Echoes nothing when the version cannot be determined.
ss_major_version() {
  local version
  version="$(ss_framework_version)"
  if [[ -n "$version" ]]; then
    echo "${version%%.*}"
  fi
}
