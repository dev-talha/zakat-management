#!/usr/bin/env bash
# Build, tag and push a new version of the app image to Docker Hub.
#
#   ./scripts/release.sh <dockerhub-user> <version>
#   e.g.  ./scripts/release.sh mithundev 1.2.0
#
# Produces two tags:  <user>/zakat-management:<version>  and  :latest
set -euo pipefail

USER="${1:?Usage: ./scripts/release.sh <dockerhub-user> <version>}"
VERSION="${2:?Usage: ./scripts/release.sh <dockerhub-user> <version>}"
IMAGE="$USER/zakat-management"

echo "==> Building $IMAGE:$VERSION (this bakes in current code + assets)"
docker build -f Dockerfile.prod -t "$IMAGE:$VERSION" -t "$IMAGE:latest" .

echo "==> Pushing to Docker Hub"
docker push "$IMAGE:$VERSION"
docker push "$IMAGE:latest"

echo "==> Released $IMAGE:$VERSION  (and updated :latest)"
echo "    Users update with:  docker compose -f docker-compose.hub.yml pull && docker compose -f docker-compose.hub.yml up -d"
