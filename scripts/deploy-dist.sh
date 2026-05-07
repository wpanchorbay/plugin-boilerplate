#!/bin/bash

# Production build script
# Compiles React and Tailwind for distribution

set -e

echo "Building Plugin Boilerplate for production..."
echo ""

# Check if node_modules exists
if [ ! -d "node_modules" ]; then
	echo "Installing dependencies..."
	npm install
fi

# Build
npm run build

echo ""
echo "Build complete! Check assets/ folder for compiled files."
