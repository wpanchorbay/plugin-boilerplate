#!/bin/bash

# Package plugin for distribution
# Creates a zip file of the plugin ready for distribution

PLUGIN_NAME="plugin-boilerplate"
VERSION=$(node -p "require('./package.json').version")

echo "Packaging $PLUGIN_NAME v$VERSION..."

# Clean previous builds
if [ -d "dist" ]; then
	rm -rf dist
fi

mkdir -p dist

# Copy plugin files to dist directory
rsync -av \
	--exclude='.git' \
	--exclude='.gitignore' \
	--exclude='.history' \
	--exclude='node_modules' \
	--exclude='dist' \
	--exclude='.env' \
	--exclude='*.log' \
	--exclude='scripts' \
	--exclude='temp_logs' \
	./ "dist/$PLUGIN_NAME/"

# Create zip archive
cd dist
zip -r "$PLUGIN_NAME-$VERSION.zip" "$PLUGIN_NAME"
cd ..

echo "Package created: dist/$PLUGIN_NAME-$VERSION.zip"
