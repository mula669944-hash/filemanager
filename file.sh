#!/usr/bin/env bash
set -euo pipefail

TARGET_DIR="/var/www/html/filemanager"
TARGET_FILE="$TARGET_DIR/index.php"
RAW_MAIN="https://raw.githubusercontent.com/mula669944-hash/filemanager/main/index.php"
RAW_MASTER="https://raw.githubusercontent.com/mula669944-hash/filemanager/master/index.php"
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
    echo "Error: Failed to download index.php from GitHub!"
    rm -f "$TMP_FILE"
    exit 1
fi

if [ ! -s "$TMP_FILE" ]; then
    echo "Error: Downloaded index.php is empty!"
    rm -f "$TMP_FILE"
    exit 1
fi

mv "$TMP_FILE" "$TARGET_FILE"
chown www-data:www-data "$TARGET_FILE" 2>/dev/null || true
chmod 644 "$TARGET_FILE"

echo "Done: $TARGET_FILE updated successfully."
