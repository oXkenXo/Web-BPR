import os
from PIL import Image

def make_white_transparent(img_path):
    try:
        img = Image.open(img_path)
        img = img.convert("RGBA")
        datas = img.getdata()
        
        newData = []
        for item in datas:
            # If the pixel is white or very close to white, make it transparent
            if item[0] > 230 and item[1] > 230 and item[2] > 230:
                newData.append((255, 255, 255, 0))
            else:
                newData.append(item)
                
        img.putdata(newData)
        img.save(img_path, "PNG")
        print(f"Success: {img_path}")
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
        make_white_transparent(img)
    else:
        print(f"File not found: {img}")
