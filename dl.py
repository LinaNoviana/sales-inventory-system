import urllib.request
import zipfile
import os
import shutil
import json

packages = {
    'barryvdh/laravel-dompdf': 'https://github.com/barryvdh/laravel-dompdf/archive/refs/tags/v3.0.1.zip',
    'dompdf/dompdf': 'https://github.com/dompdf/dompdf/archive/refs/tags/v3.0.0.zip',
    'phenx/php-font-lib': 'https://github.com/PhenX/php-font-lib/archive/refs/tags/0.5.6.zip',
    'phenx/php-svg-lib': 'https://github.com/PhenX/php-svg-lib/archive/refs/tags/0.5.3.zip',
    'masterminds/html5': 'https://github.com/Masterminds/html5-php/archive/refs/tags/2.9.0.zip',
    'sabberworm/php-css-parser': 'https://github.com/sabberworm/PHP-CSS-Parser/archive/refs/tags/8.5.1.zip'
}

vendor_dir = os.path.join(os.path.dirname(__file__), 'vendor')

print("Running manual package installation...")

for name, url in packages.items():
    print(f"Downloading {name}...")
    zip_file = os.path.join(os.path.dirname(__file__), name.replace('/', '_') + '.zip')
    
    urllib.request.urlretrieve(url, zip_file)
    
    extract_path = os.path.join(vendor_dir, name)
    if not os.path.exists(os.path.dirname(extract_path)):
        os.makedirs(os.path.dirname(extract_path))
        
    temp_extract = os.path.join(os.path.dirname(__file__), 'temp_extract_' + str(hash(name)))
    
    with zipfile.ZipFile(zip_file, 'r') as zip_ref:
        zip_ref.extractall(temp_extract)
        
    extracted_folders = [f for f in os.listdir(temp_extract) if os.path.isdir(os.path.join(temp_extract, f))]
    if extracted_folders:
        source_dir = os.path.join(temp_extract, extracted_folders[0])
        
        if os.path.exists(extract_path):
            shutil.rmtree(extract_path)
            
        shutil.move(source_dir, extract_path)
        print(f"Successfully extracted {name} to vendor/{name}")
        
    shutil.rmtree(temp_extract)
    os.remove(zip_file)

# We need an autoloader mapping for this to work natively since we bypass composer update
import sys
print("Done. But wait, replacing manual extraction with native composer is better")
