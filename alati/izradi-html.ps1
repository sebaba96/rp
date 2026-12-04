<#
Izraduje staticku HTML verziju stranice (za GitHub Pages) iz PHP stranica.

Pokrece privremeni PHP server, preuzme svaku stranicu kao HTML, prepravi
linkove s .php na .html i spremi datoteke u zadanu mapu.

(Namjerno bez hrvatskih znakova: Windows PowerShell 5.1 ih u skripti krivo cita.)

Primjer:
    .\alati\izradi-html.ps1 -Izlaz "C:\neka\mapa"
#>
param(
    [Parameter(Mandatory = $true)]
    [string]$Izlaz,
    [int]$Port = 8090
)

$ErrorActionPreference = 'Stop'

$projekt = Split-Path -Parent $PSScriptRoot
$stranice = @('index', 'o-nama', 'djelatnosti', 'kontakt', 'izjava-o-privatnosti')

$php = (Get-Command php -ErrorAction SilentlyContinue).Source
if (-not $php) {
    $php = Get-ChildItem "$env:LOCALAPPDATA\Microsoft\WinGet\Packages" -Recurse -Filter php.exe -ErrorAction SilentlyContinue |
        Select-Object -First 1 -ExpandProperty FullName
}
if (-not $php) {
    throw 'PHP nije pronaden. Instaliraj ga s: winget install --id PHP.PHP.8.4 -e'
}

New-Item -ItemType Directory -Force $Izlaz | Out-Null

$server = Start-Process -FilePath $php -ArgumentList '-S', "localhost:$Port", 'router.php' `
    -WorkingDirectory $projekt -WindowStyle Hidden -PassThru
try {
    Start-Sleep -Seconds 1

    # Svaka stranica dvaput: hrvatski (nesto.html) i engleski (nesto-en.html).
    foreach ($jezik in @('', 'en')) {
        foreach ($ime in $stranice) {
            $url = "http://localhost:$Port/$ime.php"
            $datoteka = "$ime.html"
            if ($jezik -ne '') {
                $url = "$url" + "?lang=$jezik"
                $datoteka = "$ime-$jezik.html"
            }
            $odgovor = Invoke-WebRequest -UseBasicParsing $url
            # Citaj sirove bajtove kao UTF-8, da se hrvatski znakovi ne pokvare.
            $html = [System.Text.Encoding]::UTF8.GetString($odgovor.RawContentStream.ToArray())

            # Linkovi izmedu stranica: nesto.php?lang=en -> nesto-en.html,
            # nesto.php -> nesto.html (i sa #sidrom).
            $html = [regex]::Replace($html, '((?:href|action)=")([a-z0-9-]+)\.php\?lang=([a-z]+)', '$1$2-$3.html')
            $html = [regex]::Replace($html, '((?:href|action)=")([a-z0-9-]+)\.php', '$1$2.html')
            # Sigurnosni token obrasca ima smisla samo uz PHP.
            $html = [regex]::Replace($html, '\s*<input type="hidden" name="csrf"[^>]*>', '')

            $put = Join-Path $Izlaz $datoteka
            [System.IO.File]::WriteAllText($put, $html, (New-Object System.Text.UTF8Encoding $false))
            Write-Host "Izradeno: $datoteka"
        }
    }
}
finally {
    Stop-Process -Id $server.Id -Force -ErrorAction SilentlyContinue
}
