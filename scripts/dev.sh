#!/bin/bash

# Development script for Plugin Boilerplate
# Starts webpack dev server and Tailwind CSS watch mode

set -e

echo "Starting Plugin Boilerplate development environment..."
echo ""

# Check if node_modules exists
if [ ! -d "node_modules" ]; then
	echo "Installing dependencies..."
	npm install
fi

# Start development servers
npm start
