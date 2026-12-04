<#
Priprema PHP verziju stranice za upload na hosting.

U mapu za-upload\public_html kopira samo datoteke koje stranica koristi, uz upute
(UPUTE.txt) napravi i za-upload\rijekaprojekt-energetika.zip za upload preko
upravljackog sucelja hostinga. Mapa za-upload je u .gitignore.

Ako postoji includes\mail-config.php (s postavkama poste), kopira se i on; inace se
kopira samo predlozak mail-config.example.php.

Zip se slaze izravno iz datoteka projekta, a ne iz kopija: OneDrive tek kopirane
datoteke zakljuca dok ih sinkronizira.

(Namjerno bez hrvatskih znakova: Windows PowerShell 5.1 ih u skripti krivo cita.)

Primjer:
    .\alati\pripremi-upload.ps1
#>
$ErrorActionPreference = 'Stop'

$projekt = Split-Path -Parent $PSScriptRoot
$izlaz = Join-Path $projekt 'za-upload'
$web = Join-Path $izlaz 'public_html'
$zip = Join-Path $izlaz 'rijekaprojekt-energetika.zip'

# Sve sto stranica treba na posluzitelju.
$popis = @(
    '.htaccess',
    'index.php', 'o-nama.php', 'djelatnosti.php', 'kontakt.php', 'izjava-o-privatnosti.php',
    'includes\.htaccess', 'includes\bootstrap.php', 'includes\config.php', 'includes\functions.php',
    'includes\karta-tocke.php', 'includes\mailer.php', 'includes\mail-config.example.php',
    'data\.htaccess',
    'lang\.htaccess', 'lang\tekstovi.json',
    'STR_kotlovnica_export\result-opt-ploca-logo-izbocen.glb'
)
foreach ($mapa in @('assets', '1_logo klijenata')) {
    Get-ChildItem -LiteralPath (Join-Path $projekt $mapa) -Recurse -Force -File | ForEach-Object {
        $popis += $_.FullName.Substring($projekt.Length + 1)
    }
}
if (Test-Path (Join-Path $projekt 'includes\mail-config.php')) {
    $popis += 'includes\mail-config.php'
    Write-Host 'Ukljucen includes\mail-config.php - provjeri SMTP podatke prije uploada.'
}
else {
    Write-Host 'Nema includes\mail-config.php - napravi ga na hostingu iz mail-config.example.php.'
}

if (Test-Path $izlaz) {
    Remove-Item -Recurse -Force $izlaz
}
New-Item -ItemType Directory -Force $web | Out-Null

Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem
$arhiva = [System.IO.Compression.ZipFile]::Open($zip, 'Create')
try {
    foreach ($f in $popis) {
        $izvor = Join-Path $projekt $f
        $cilj = Join-Path $web $f
        New-Item -ItemType Directory -Force (Split-Path -Parent $cilj) | Out-Null
        Copy-Item -LiteralPath $izvor -Destination $cilj
        [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile(
            $arhiva, $izvor, $f.Replace('\', '/'), [System.IO.Compression.CompressionLevel]::Optimal) | Out-Null
    }
}
finally {
    $arhiva.Dispose()
}

Copy-Item -LiteralPath (Join-Path $PSScriptRoot 'UPUTE-upload.txt') -Destination (Join-Path $izlaz 'UPUTE.txt')

$velicina = (Get-ChildItem -LiteralPath $web -Recurse -Force -File | Measure-Object Length -Sum).Sum / 1MB
$zipMb = (Get-Item -LiteralPath $zip).Length / 1MB
Write-Host ('Gotovo: {0} datoteka, {1:N1} MB; zip {2:N1} MB' -f $popis.Count, $velicina, $zipMb)
