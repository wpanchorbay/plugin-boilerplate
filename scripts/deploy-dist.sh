#!/bin/bash

# Production build script
# Compiles React and Tailwind for distribution

set -e

echo "Building Plugin Boilerplate for production..."
echo ""

# Check if node_modules exists
if [ ! -d "node_modules" ]; then
	echo "Installing dependencies..."
	if command -v pnpm >/dev/null 2>&1; then
		pnpm install
	else
		echo "pnpm is required for this project"
		exit 1
	fi
fi

# Build
if command -v pnpm >/dev/null 2>&1; then
  pnpm run build
else
  echo "pnpm is required for this project"
  exit 1
fi

echo ""
echo "Build complete! Check assets/ folder for compiled files."
