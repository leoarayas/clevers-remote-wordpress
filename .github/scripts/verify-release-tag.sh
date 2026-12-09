#!/usr/bin/env bash
set -euo pipefail

stable_tag="$(awk '/^Stable tag:/ { sub(/^Stable tag:[[:space:]]*/, ""); print $1; exit }' readme.txt)"

if [[ -z "$stable_tag" ]]; then
    echo "::error::No Stable tag found in readme.txt." >&2
    exit 1
fi

if [[ ! "$stable_tag" =~ ^[0-9]+\.[0-9]+\.[0-9]+$ ]]; then
    echo "::error::Stable tag '${stable_tag}' must use the X.Y.Z release format." >&2
    exit 1
fi

release_tag="v${stable_tag}"

if ! git show-ref --verify --quiet "refs/tags/${release_tag}"; then
    echo "::error::Stable tag ${stable_tag} requires git tag ${release_tag}." >&2
    echo "Create and push ${release_tag} for the published release." >&2
    exit 1
fi

echo "Stable tag ${stable_tag} has corresponding git tag ${release_tag}."
