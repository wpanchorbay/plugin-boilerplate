#!/bin/bash

# Development script for Plugin Boilerplate
# Starts webpack dev server and Tailwind CSS watch mode

set -e

echo "Starting Plugin Boilerplate development environment..."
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

# Start development servers
if command -v pnpm >/dev/null 2>&1; then
  pnpm run start
else
  echo "pnpm is required for this project"
  exit 1
fi
