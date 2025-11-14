import zipfile
import os

def create_zip(directory, output_filename):
    with zipfile.ZipFile(output_filename, 'w', zipfile.ZIP_DEFLATED) as zipf:
        for root, dirs, files in os.walk(directory):
            # Skip .git directory
            dirs[:] = [d for d in dirs if d != '.git']
            
            for file in files:
                file_path = os.path.join(root, file)
                # Create relative path for archive
                arcname = os.path.relpath(file_path, start=os.path.dirname(directory))
                zipf.write(file_path, arcname)
                print(f"Added: {arcname}")

create_zip('iq_system', 'iq_system_modern.zip')
print("\nZip created successfully!")
