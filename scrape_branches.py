import urllib.request
import re
import os
import json

def run():
    url = 'https://bankkertaraharja.co.id/jaringan-kantor-cabang'
    print(f"Fetching {url}")
    
    req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
    try:
        html = urllib.request.urlopen(req).read().decode('utf-8')
    except Exception as e:
        print(f"Error fetching URL: {e}")
        return

    # Create directory if it doesn't exist
    target_dir = 'public/images/branches'
    if not os.path.exists(target_dir):
        os.makedirs(target_dir)

    # Extract all portfolio images from the website
    # Looking at similar bootstrapmade templates, the portfolio section uses class="img-fluid" and they are wrapped in <a> tags or just <img src="...">
    # Let's just grab all images in 'assets/img/portfolio/' or similar that might represent branches
    img_urls = re.findall(r'<img[^>]+src="([^"]+)"', html)
    
    branch_images = []
    for img_url in img_urls:
        original_url = img_url
        if not img_url.startswith('http'):
            if img_url.startswith('/'):
                img_url = 'https://bankkertaraharja.co.id' + img_url
            else:
                img_url = 'https://bankkertaraharja.co.id/' + img_url
                
        # Typical branch images in this template might be in assets/img/portfolio/
        if 'portfolio' in img_url.lower() or 'upload' in img_url.lower():
            branch_images.append(img_url)

    branch_images = list(set(branch_images))
    print(f"Found {len(branch_images)} potential branch images.")
    for i, img_url in enumerate(branch_images):
        print(f"Found: {img_url}")
        
if __name__ == '__main__':
    run()
