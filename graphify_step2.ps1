$py = Get-Content graphify-out\.graphify_python
& $py -c "
import json
from graphify.detect import detect
from pathlib import Path
result = detect(Path('.').resolve())
print(json.dumps(result, ensure_ascii=False))
" | Out-File -FilePath graphify-out\.graphify_detect.json -Encoding utf8

$json = Get-Content graphify-out\.graphify_detect.json | ConvertFrom-Json
$total_files = $json.total_files
$total_words = $json.total_words

Write-Host "Corpus: $total_files files · ~$total_words words"
if ($json.files.code) { Write-Host "  code: $($json.files.code.Count) files" }
if ($json.files.document) { Write-Host "  docs: $($json.files.document.Count) files" }
if ($json.files.paper) { Write-Host "  papers: $($json.files.paper.Count) files" }
if ($json.files.image) { Write-Host "  images: $($json.files.image.Count) files" }
if ($json.files.video) { Write-Host "  video: $($json.files.video.Count) files" }
