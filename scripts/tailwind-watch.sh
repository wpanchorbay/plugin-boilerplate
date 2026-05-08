#!/bin/bash

# Polling-based Tailwind watch loop for constrained Linux environments.
# Rebuilds the CSS periodically without relying on inotify.

set -e

echo "Starting Tailwind polling loop..."

while true; do
	pnpm run tailwindbuild
	sleep 2
done
