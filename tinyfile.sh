#!/usr/bin/env bash
set -euo pipefail

TARGET_DIR="/var/www/html/filemanager"
TARGET_FILE="$TARGET_DIR/index.php"
RAW_MAIN="https://raw.githubusercontent.com/prasathmani/tinyfilemanager/main/tinyfilemanager.php"
RAW_MASTER="https://raw.githubusercontent.com/prasathmani/tinyfilemanager/master/tinyfilemanager.php"
TMP_FILE="$(mktemp)"

if [ ! -d "$TARGET_DIR" ]; then
    echo "Error: $TARGET_DIR folder not found!"
    exit 1
fi

if curl -fsSL "$RAW_MAIN" -o "$TMP_FILE"; then
    :
elif curl -fsSL "$RAW_MASTER" -o "$TMP_FILE"; then
    :
else
    echo "Error: Failed to download tinyfilemanager.php from GitHub!"
    rm -f "$TMP_FILE"
    exit 1
fi

if [ ! -s "$TMP_FILE" ]; then
    echo "Error: Downloaded file is empty!"
    rm -f "$TMP_FILE"
    exit 1
fi

mv "$TMP_FILE" "$TARGET_FILE"
chown www-data:www-data "$TARGET_FILE" 2>/dev/null || true
chmod 644 "$TARGET_FILE"

echo "Done: $TARGET_FILE replaced with Tiny File Manager successfully."
