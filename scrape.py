import urllib.request, re
try:
    html = urllib.request.urlopen('https://bankkertaraharja.co.id/').read().decode('utf-8')
    urls = re.findall(r'<img[^>]+src="([^"]+)"', html)
    for u in set(urls):
        print(u)
except Exception as e:
    print(e)
