param([string]$Node = 'node')
$ErrorActionPreference = 'Stop'
$root = Split-Path $PSScriptRoot -Parent
Push-Location $root
try {
    $phpFiles = @(Get-ChildItem -File -Filter '*.php')
    foreach ($file in $phpFiles) {
        & php -l $file.FullName
        if ($LASTEXITCODE -ne 0) { throw "PHP syntax check failed: $($file.Name)" }
    }
    & $Node --check assets/site.js
    if ($LASTEXITCODE -ne 0) { throw 'JavaScript syntax check failed.' }
    foreach ($page in @('home','about','explore','evolve','excel','ai-lab','resources','forms','blog','contact')) {
        $html = (& php -d display_errors=1 scripts/preview.php $page 2>&1 | Out-String)
        if ($LASTEXITCODE -ne 0 -or $html -match '(Fatal error|Warning:|Notice:|Deprecated:)' -or $html -notmatch '<h1' -or $html -notmatch '</html>') {
            throw "Preview rendering failed: $page"
        }
    }

    $style = Get-Content style.css -Raw -Encoding UTF8
    $functions = Get-Content functions.php -Raw -Encoding UTF8
    $version = [regex]::Match($style, '(?m)^Version:\s*(\S+)').Groups[1].Value
    $runtimeVersion = [regex]::Match($functions, "define\('PRAGYANX_VER', '([^']+)'\)").Groups[1].Value
    if (!$version -or $version -ne $runtimeVersion) { throw 'Theme versions must match.' }
    foreach ($match in [regex]::Matches($functions, "'tpl'\s*=>\s*'([^']+)'")) {
        if (!(Test-Path -LiteralPath $match.Groups[1].Value)) { throw "Missing template: $($match.Groups[1].Value)" }
    }
    foreach ($file in $phpFiles) {
        $source = Get-Content $file.FullName -Raw -Encoding UTF8
        foreach ($match in [regex]::Matches($source, "['\x22]/?([\w-]+\.(?:png|svg|js))['\x22]")) {
            $asset = Join-Path assets $match.Groups[1].Value
            if (!(Test-Path -LiteralPath $asset)) { throw "Missing asset: $asset" }
        }
    }

    Add-Type -AssemblyName System.IO.Compression
    Add-Type -AssemblyName System.IO.Compression.FileSystem
    New-Item -ItemType Directory -Path dist -Force | Out-Null
    $zipPath = Join-Path $root "dist/pragyanx-3e-$version.zip"
    $files = @($phpFiles) + @(Get-Item style.css,theme.css,README.txt) + @(Get-ChildItem assets -File -Recurse)
    $stream = [System.IO.File]::Open($zipPath, [System.IO.FileMode]::Create)
    $archive = [System.IO.Compression.ZipArchive]::new($stream, [System.IO.Compression.ZipArchiveMode]::Create)
    try {
        foreach ($file in $files) {
            $relative = $file.FullName.Substring($root.Length + 1).Replace('\', '/')
            [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile($archive, $file.FullName, "pragyanx-3e/$relative") | Out-Null
        }
    } finally { $archive.Dispose(); $stream.Dispose() }
    $archive = [System.IO.Compression.ZipFile]::OpenRead($zipPath)
    try {
        if ($archive.Entries.Count -ne $files.Count) { throw 'Archive file count mismatch.' }
        foreach ($entry in $archive.Entries) {
            $relative = $entry.FullName.Substring('pragyanx-3e/'.Length)
            $inputStream = $entry.Open()
            $original = [System.IO.File]::OpenRead((Join-Path $root $relative))
            $algorithm = [System.Security.Cryptography.SHA256]::Create()
            try {
                $packed = [Convert]::ToBase64String($algorithm.ComputeHash($inputStream))
                $source = [Convert]::ToBase64String($algorithm.ComputeHash($original))
                if ($packed -ne $source) { throw "Archive content mismatch: $relative" }
            } finally { $inputStream.Dispose(); $original.Dispose(); $algorithm.Dispose() }
        }
    } finally { $archive.Dispose() }
    $hash = (Get-FileHash $zipPath -Algorithm SHA256).Hash.ToLowerInvariant()
    [System.IO.File]::WriteAllText("$zipPath.sha256", "$hash  $([System.IO.Path]::GetFileName($zipPath))`n")
    Write-Host "Validated $($phpFiles.Count) PHP files, JavaScript, versions, templates and asset references."
    Write-Host "Built and verified $($files.Count) files: $zipPath"
} finally { Pop-Location }
