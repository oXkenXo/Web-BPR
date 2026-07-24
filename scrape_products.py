import os
import requests
from bs4 import BeautifulSoup
from urllib.parse import urljoin

base_url = "https://bankkertaraharja.co.id"
urls = [
    {"url": "https://bankkertaraharja.co.id/produk/simpanan", "category": "simpanan"},
    {"url": "https://bankkertaraharja.co.id/produk/pinjaman", "category": "pinjaman"}
]

os.makedirs("public/storage/products", exist_ok=True)

products = []

for item in urls:
    print(f"Scraping {item['url']}...")
    response = requests.get(item['url'])
    soup = BeautifulSoup(response.content, 'html.parser')
    
    # Based on standard bootstrap/layout, products are usually in grid cards
    # Let's find all images and their nearest text
    # Looking at the website structure, typically there's a div with a specific class, or we can just find cards.
    # We will try to find something that looks like a product card.
    
    # In the screenshot, we see cards with an image and a title below it.
    # Let's inspect typical structure. We can look for `img` tags.
    for img in soup.find_all('img'):
        src = img.get('src')
        if not src: continue
        
        # skip logos and banners
        if 'logo' in src.lower() or 'banner' in src.lower() or 'slider' in src.lower() or 'wa' in src.lower():
            continue
            
        # Get absolute url
        img_url = urljoin(base_url, src)
        
        # Try to find the title. Often it's in the next sibling or parent's sibling or inside a heading nearby
        # The easiest is to download the image and use the filename if title is hard to get, or we can look for `h3`, `h4`, `h5` or `p` near it.
        parent = img.parent
        title = ""
        while parent and parent.name != 'body':
            heading = parent.find(['h3', 'h4', 'h5', 'h2', 'strong'])
            if heading and heading.text.strip():
                title = heading.text.strip()
                break
            parent = parent.parent
            
        if not title:
            # Fallback to alt text or filename
            title = img.get('alt', '').strip()
            if not title:
                title = os.path.basename(src).split('.')[0].replace('-', ' ').title()
                
        # To avoid duplicates and irrelevant small icons
        if len(title) < 3 or 'icon' in src.lower():
            continue
            
        print(f"Found product: {title} - {img_url}")
        
        # Download image
        filename = os.path.basename(src)
        filepath = f"public/storage/products/{item['category']}_{filename}"
        
        try:
            img_data = requests.get(img_url).content
            with open(filepath, 'wb') as handler:
                handler.write(img_data)
            products.append({
                "category": item['category'],
                "title": title,
                "image_path": f"storage/products/{item['category']}_{filename}"
            })
        except Exception as e:
            print(f"Failed to download {img_url}: {e}")

# Generate a PHP seeder or just dump the data
php_code = "<?php\n\nreturn [\n"
for p in products:
    php_code += f"    ['category' => '{p['category']}', 'title' => '{p['title']}', 'image' => '{p['image_path']}'],\n"
php_code += "];\n"

with open("scraped_products_data.php", "w") as f:
    f.write(php_code)

print("Scraping completed. Data saved to scraped_products_data.php")
