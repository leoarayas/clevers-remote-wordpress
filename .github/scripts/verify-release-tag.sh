#!/usr/bin/env bash
set -euo pipefail

extract_stable_tag() {
    awk '/^Stable tag:/ { sub(/^Stable tag:[[:space:]]*/, ""); print $1; exit }' | tr -d '\r'
}

validate_stable_tag() {
    local version="$1"
    local source="$2"

    if [[ -z "$version" ]]; then
        echo "::error::No Stable tag found in ${source}." >&2
        return 1
    fi

    if [[ "$version" == "trunk" ]]; then
        echo "::error::Stable tag 'trunk' in ${source} is not a release; use X.Y.Z." >&2
        return 1
    fi

    if [[ ! "$version" =~ ^[0-9]+\.[0-9]+\.[0-9]+$ ]]; then
        echo "::error::Stable tag '${version}' in ${source} must use the X.Y.Z release format." >&2
        return 1
    fi
}

if [[ ! -f readme.txt ]]; then
    echo "::error::readme.txt not found in the working tree." >&2
    exit 1
fi

stable_tag="$(extract_stable_tag < readme.txt)"
if ! validate_stable_tag "$stable_tag" "readme.txt"; then
    exit 1
fi

release_tag="v${stable_tag}"
release_ref="refs/tags/${release_tag}"

if ! git show-ref --verify --quiet "$release_ref"; then
    echo "::error::Stable tag ${stable_tag} requires git tag ${release_tag}." >&2
    echo "Create and push ${release_tag} for the published release." >&2
    exit 1
fi

# El tag tiene que estar en main: con squash/rebase un tag puesto sobre el
# commit del PR quedaria fuera del historial publicado.
ancestor_base="origin/main"

if ! git rev-parse --verify --quiet "$ancestor_base" >/dev/null; then
    ancestor_base="HEAD"
fi

if ! git merge-base --is-ancestor "$release_ref" "$ancestor_base"; then
    echo "::error::Release tag ${release_tag} must be an ancestor of ${ancestor_base}." >&2
    exit 1
fi

if ! tagged_readme="$(git show "${release_ref}:readme.txt" 2>/dev/null)"; then
    echo "::error::Release tag ${release_tag} does not contain a readable readme.txt." >&2
    exit 1
fi

tagged_stable_tag="$(printf '%s\n' "$tagged_readme" | extract_stable_tag)"
if ! validate_stable_tag "$tagged_stable_tag" "readme.txt at ${release_tag}"; then
    exit 1
fi

if [[ "$tagged_stable_tag" != "$stable_tag" ]]; then
    echo "::error::Stable tag mismatch: readme.txt has ${stable_tag}, but ${release_tag}:readme.txt has ${tagged_stable_tag}." >&2
    exit 1
fi

echo "Release tag ${release_tag} is an ancestor of HEAD and both readme.txt versions declare ${stable_tag}."
