import zipfile
import os

def zipdir(path, ziph):
    for root, dirs, files in os.walk(path):
        # Skip .git directory
        if '.git' in root:
            continue
        for file in files:
            file_path = os.path.join(root, file)
            arcname = os.path.relpath(file_path, os.path.dirname(path))
            ziph.write(file_path, arcname)

with zipfile.ZipFile('iq_system_modern.zip', 'w', zipfile.ZIP_DEFLATED) as zipf:
    zipdir('iq_system/', zipf)

print("Zip file created successfully!")
