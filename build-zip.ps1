$root = 'C:\Users\Brian\Desktop\Files and work\Projects\Xpressbud'
$src  = Join-Path $root 'wp-content\themes\xpressbud'
$dst  = Join-Path $root 'xpressbud-theme.zip'

Add-Type -AssemblyName System.IO.Compression.FileSystem
if (Test-Path $dst) { Remove-Item $dst }

$zip = [System.IO.Compression.ZipFile]::Open($dst, 'Create')
Get-ChildItem -Recurse -File $src | ForEach-Object {
    $rel = 'xpressbud/' + ($_.FullName.Substring($src.Length + 1) -replace '\\', '/')
    [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip, $_.FullName, $rel) | Out-Null
}
$zip.Dispose()

# Verify: list entry names (first 10 + count)
$z = [System.IO.Compression.ZipFile]::OpenRead($dst)
Write-Output ("Entries: " + $z.Entries.Count)
$z.Entries | Select-Object -First 12 | ForEach-Object { Write-Output $_.FullName }
$bad = $z.Entries | Where-Object { $_.FullName -match '\\' }
if ($bad) { Write-Output 'WARNING: backslash entries found' } else { Write-Output 'Path format OK' }
$z.Dispose()
Write-Output ("Zip size: {0:N1} KB" -f ((Get-Item $dst).Length / 1KB))
