@REM ----------------------------------------------------------------------------
@REM Maven Wrapper pour Windows (cmd / PowerShell) - LAB 11
@REM Telecharge la distribution Maven de .mvn\wrapper\maven-wrapper.properties
@REM dans %USERPROFILE%\.m2\wrapper\dists puis l'execute.
@REM Utilisation : mvnw.cmd spring-boot:run   |   .\mvnw.cmd test
@REM ----------------------------------------------------------------------------
@echo off
setlocal
set "BASEDIR=%~dp0"
set "MVNW_ARGS=%*"
powershell -NoProfile -ExecutionPolicy Bypass -Command ^
  "$ErrorActionPreference='Stop';" ^
  "$base=$env:BASEDIR.TrimEnd('\');" ^
  "$url=((Get-Content (Join-Path $base '.mvn\wrapper\maven-wrapper.properties')) | Where-Object { $_ -like 'distributionUrl=*' }).Split('=',2)[1].Trim();" ^
  "$zip=Split-Path $url -Leaf; $name=$zip -replace '-bin.zip$','';" ^
  "$home2=if($env:MAVEN_USER_HOME){$env:MAVEN_USER_HOME}else{Join-Path $env:USERPROFILE '.m2'};" ^
  "$dir=Join-Path $home2 ('wrapper\dists\' + $name);" ^
  "$mvn=Join-Path $dir ($name + '\bin\mvn.cmd');" ^
  "if(-not (Test-Path $mvn)){ New-Item -ItemType Directory -Force -Path $dir | Out-Null; Write-Host ('mvnw: telechargement de ' + $url); $tmp=Join-Path $dir $zip; [Net.ServicePointManager]::SecurityProtocol=[Net.SecurityProtocolType]::Tls12; Invoke-WebRequest -UseBasicParsing -Uri $url -OutFile $tmp; Expand-Archive -Force -Path $tmp -DestinationPath $dir; Remove-Item $tmp };" ^
  "Set-Content -Path (Join-Path $env:TEMP 'mvnw-path.txt') -Value $mvn -Encoding ASCII"
if errorlevel 1 exit /b 1
set /p MVN_CMD=<"%TEMP%\mvnw-path.txt"
call "%MVN_CMD%" -f "%BASEDIR%pom.xml" %MVNW_ARGS%
exit /b %ERRORLEVEL%
