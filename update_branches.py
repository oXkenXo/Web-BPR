import urllib.request
import os
import sqlite3

def run():
    images = ['01.jpg', '02.jpg', '03.jpg', '05.jpg', '11.jpg', '14.jpg', '15.jpg', '16.jpg']
    base_url = 'https://bankkertaraharja.co.id/assets/img/kantor_cabang/'
    target_dir = 'public/images/branches'
    
    if not os.path.exists(target_dir):
        os.makedirs(target_dir)

    downloaded = []
    for img in images:
        url = base_url + img
        print(f"Downloading {url}...")
        try:
            req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
            data = urllib.request.urlopen(req).read()
            filepath = os.path.join(target_dir, img)
            with open(filepath, 'wb') as f:
                f.write(data)
            downloaded.append('images/branches/' + img)
        except Exception as e:
            print(f"Error downloading {img}: {e}")

    # Now update database
    if downloaded:
        print("Updating database with images...")
        conn = sqlite3.connect('database/database.sqlite')
        c = conn.cursor()
        c.execute("SELECT id FROM branches")
        branches = c.fetchall()
        
        for i, branch in enumerate(branches):
            branch_id = branch[0]
            # Use modulo to cycle through downloaded images if there are more branches than images
            img_url = downloaded[i % len(downloaded)]
            c.execute("UPDATE branches SET image_url = ? WHERE id = ?", (img_url, branch_id))
        
        conn.commit()
        conn.close()
        print("Database updated!")

if __name__ == '__main__':
    run()
