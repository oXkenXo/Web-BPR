import urllib.request
import re

def run():
    url = 'https://bankkertaraharja.co.id/jaringan-kantor-cabang'
    req = urllib.request.Request(url, headers={'User-Agent': 'Mozilla/5.0'})
    try:
        html = urllib.request.urlopen(req).read().decode('utf-8')
        img_urls = re.findall(r'<img[^>]+src="([^"]+)"', html)
        for u in img_urls:
            print(u)
    except Exception as e:
        print(f"Error fetching URL: {e}")

if __name__ == '__main__':
    run()
