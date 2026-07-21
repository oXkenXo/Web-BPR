import os
import math
from PIL import Image

def remove_white_bg_soft(img_path):
    try:
        img = Image.open(img_path).convert("RGBA")
        datas = img.getdata()
        
        newData = []
        for item in datas:
            r, g, b, a = item
            
            # Calculate distance to pure white (255, 255, 255)
            dist_to_white = math.sqrt((255 - r)**2 + (255 - g)**2 + (255 - b)**2)
            
            # Threshold for softness. 0 is pure white.
            # If distance is less than 150, we start making it transparent.
            threshold = 130
            if dist_to_white < threshold:
                # Map distance to alpha (0 distance = 0 alpha, threshold distance = 255 alpha)
                # We also darken the pixel slightly so the white edge doesn't show up as a white halo
                new_a = int((dist_to_white / threshold) * 255)
                # Blend the color towards the original color based on alpha
                newData.append((r, g, b, new_a))
            else:
                newData.append(item)
                
        img.putdata(newData)
        img.save(img_path, "PNG")
        print(f"Soft removed: {img_path}")
    except Exception as e:
        print(f"Error on {img_path}: {e}")

images = [
    "public/images/logo-burung.png",
    "public/images/logo-bpr.png",
    "public/images/ojk.png",
    "public/images/lps.png"
]

for img in images:
    if os.path.exists(img):
        remove_white_bg_soft(img)
    else:
        print(f"Not found: {img}")
