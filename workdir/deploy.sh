#!/bin/bash
# Deploy theme: bump version, rebuild zip, upload & replace via browser
set -e
cd /home/z/my-project/workdir

# bump versions
VER=$(grep -oP "define\( 'NEXORA_VERSION', '\K[0-9.]+" nexora/functions.php)
MAJOR=$(echo $VER | cut -d. -f1)
MINOR=$(echo $VER | cut -d. -f2)
PATCH=$(echo $VER | cut -d. -f3)
NEWPATCH=$((PATCH+1))
NEWVER="$MAJOR.$MINOR.$NEWPATCH"
sed -i "s/define( 'NEXORA_VERSION', '$VER' );/define( 'NEXORA_VERSION', '$NEWVER' );/" nexora/functions.php
sed -i "s/^Version: .*/Version: $NEWVER/" nexora/style.css
echo "Version: $VER -> $NEWVER"

rm -f nexora.zip
zip -r nexora.zip nexora > /dev/null
echo "Zip built: $(du -h nexora.zip | cut -f1)"

# upload via browser
agent-browser tab t1 > /dev/null 2>&1 || true
agent-browser open "https://mochwafiqizna.infinityfreeapp.com/wp-admin/theme-install.php?browse=upload" | tail -1
sleep 3
agent-browser find role button click --name "Upload Theme" > /dev/null 2>&1
sleep 2
# find file input ref
FILEREF=$(agent-browser snapshot -i | grep -oE 'button "Theme zip file" \[ref=e[0-9]+\]' | grep -oE 'e[0-9]+' | head -1)
echo "file input: $FILEREF"
agent-browser upload @$FILEREF /home/z/my-project/workdir/nexora.zip | tail -1
sleep 2
agent-browser find role button click --name "Install Now" > /dev/null 2>&1
sleep 22
agent-browser find role link click --name "Replace installed with uploaded" | tail -1
sleep 28
echo "DEPLOYED $NEWVER"
