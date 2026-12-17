$r1 = Invoke-WebRequest -Uri "http://127.0.0.1:8888/" -SessionVariable s -UseBasicParsing
Write-Host "=== DEFAULT (ID) ==="
if ($r1.Content -match 'Solusi IT Terintegrasi') { Write-Host "✓ ID hero.title present" }
if ($r1.Content -match 'Jadwalkan Konsultasi') { Write-Host "✓ ID CTA text" }

$token = if ($r1.Content -match 'name="_token"\s+value="([^"]+)"') { $Matches[1] } else { "" }
Write-Host ("CSRF: {0}..." -f $token.Substring(0, [Math]::Min(10, $token.Length)))

try {
    $r2 = Invoke-WebRequest -Uri "http://127.0.0.1:8888/locale/en" -Method POST -Body @{ _token = $token } -WebSession $s -UseBasicParsing -MaximumRedirection 0 -ErrorAction Stop
} catch {
    Write-Host "POST /locale/en: redirect OK"
}

$r3 = Invoke-WebRequest -Uri "http://127.0.0.1:8888/" -WebSession $s -UseBasicParsing
Write-Host ""
Write-Host "=== AFTER SWITCH TO EN ==="
if ($r3.Content -match 'Integrated IT Solutions for Your Business Future') { Write-Host "✓ EN hero.title present" }
if ($r3.Content -match 'Get Free Consultation') { Write-Host "✓ EN CTA text" }
if ($r3.Content -match 'selected.*en') { Write-Host "✓ Dropdown shows EN selected" }
if ($r3.Content -match '<html lang="en"') { Write-Host "✓ HTML lang=en" }
if ($r3.Content -match 'Solusi IT Terintegrasi') { Write-Host "✗ ID text still present (should not be)" }

$token2 = if ($r3.Content -match 'name="_token"\s+value="([^"]+)"') { $Matches[1] } else { "" }
try {
    $r4 = Invoke-WebRequest -Uri "http://127.0.0.1:8888/locale/id" -Method POST -Body @{ _token = $token2 } -WebSession $s -UseBasicParsing -MaximumRedirection 0 -ErrorAction Stop
} catch {
    Write-Host ""
    Write-Host "POST /locale/id: redirect OK"
}

$r5 = Invoke-WebRequest -Uri "http://127.0.0.1:8888/" -WebSession $s -UseBasicParsing
Write-Host ""
Write-Host "=== SWITCH BACK TO ID ==="
if ($r5.Content -match 'Solusi IT Terintegrasi') { Write-Host "✓ Back to ID hero.title" }
if ($r5.Content -match 'Jadwalkan Konsultasi') { Write-Host "✓ ID CTA text" }
if ($r5.Content -match '<html lang="id"') { Write-Host "✓ HTML lang=id" }