; INLISLite v3.3 — Inno Setup Installer
; =========================================
; Cara pakai:
;   1. Install Inno Setup (https://jrsoftware.org/isdl.php)
;   2. Copy folder 'laragon' lengkap ke direktori yang sama dengan file .iss ini
;   3. Klik kanan installer.iss → Compile
;   4. Hasil: INLISLite-v3.3-Setup.exe
;
; Struktur direktori build:
;   installer-build/
;     installer.iss
;     env-template.txt
;     post-install.ps1
;     start.bat
;     inlislite_v33.sql
;     laragon/
;       laragon.exe
;       bin/
;       data/
;       etc/
;       tmp/
;       usr/
;       www/
;         inlislite33/
;           ... (seluruh app)

#define MyAppName "INLISLite v3.3"
#define MyAppVersion "3.3.0"
#define MyAppPublisher "Perpustakaan Nasional RI"
#define MyAppURL "https://inlislite.perpusnas.go.id/"
#define MyAppExeName "start.bat"

[Setup]
AppId={{A1B2C3D4-E5F6-7890-ABCD-EF1234567890}
AppName={#MyAppName}
AppVersion={#MyAppVersion}
AppPublisher={#MyAppPublisher}
AppPublisherURL={#MyAppURL}
AppSupportURL={#MyAppURL}
AppUpdatesURL={#MyAppURL}

DefaultDirName=C:\laragon
DisableDirPage=no
DisableProgramGroupPage=yes
AllowNoIcons=yes

OutputDir=.
OutputBaseFilename=INLISLite-v3.3-Setup

Compression=lzma2/max
SolidCompression=yes
InternalCompressLevel=max

; Target Windows 10/11 64-bit
ArchitecturesAllowed=x64
ArchitecturesInstallIn64BitMode=x64
MinVersion=10.0

; Beri tahu antivirus bahwa ini installer yang aman
PrivilegesRequired=admin
SetupIconFile=laragon\laragon.exe

; Bahasa
ShowLanguageDialog=no
LanguageDetectionMethod=none

[Languages]
Name: "indonesian"; MessagesFile: "compiler:Languages\Indonesian.isl"

; ─── FILE UNTUK DIINSTALL ───

[Files]
; =================== ROOT LARAGON ===================
Source: "laragon\laragon.exe"; DestDir: "{app}"; Flags: ignoreversion
Source: "laragon\laragon.ini"; DestDir: "{app}"; Flags: ignoreversion
Source: "laragon\packages.conf"; DestDir: "{app}"; Flags: ignoreversion
Source: "laragon\Procfile"; DestDir: "{app}"; Flags: ignoreversion
Source: "laragon\user.cmd"; DestDir: "{app}"; Flags: ignoreversion
Source: "laragon\EULA.txt"; DestDir: "{app}"; Flags: ignoreversion
Source: "laragon\index.php"; DestDir: "{app}"; Flags: ignoreversion

; =================== BIN ===================
; Apache
Source: "laragon\bin\apache\*"; DestDir: "{app}\bin\apache"; Flags: ignoreversion recursesubdirs createallsubdirs; Excludes: "*.log"

; MySQL (portable, tanpa data)
Source: "laragon\bin\mysql\*"; DestDir: "{app}\bin\mysql"; Flags: ignoreversion recursesubdirs createallsubdirs; Excludes: "*.log,data\*"

; Nginx
Source: "laragon\bin\nginx\*"; DestDir: "{app}\bin\nginx"; Flags: ignoreversion recursesubdirs createallsubdirs; Excludes: "*.log"

; PHP
Source: "laragon\bin\php\*"; DestDir: "{app}\bin\php"; Flags: ignoreversion recursesubdirs createallsubdirs; Excludes: "*.log"

; =================== ETC ===================
Source: "laragon\etc\*"; DestDir: "{app}\etc"; Flags: ignoreversion recursesubdirs createallsubdirs

; =================== USR ===================
Source: "laragon\usr\*"; DestDir: "{app}\usr"; Flags: ignoreversion recursesubdirs createallsubdirs

; =================== DATA ===================
Source: "laragon\data\*"; DestDir: "{app}\data"; Flags: ignoreversion recursesubdirs createallsubdirs; Excludes: "mysql\*"

; Buat folder data\mysql kosong untuk diisi nanti
[Dirs]
Name: "{app}\data\mysql"

; =================== WWW / INLISLite ===================
Source: "laragon\www\inlislite33\app\*"; DestDir: "{app}\www\inlislite33\app"; Flags: ignoreversion recursesubdirs createallsubdirs; Excludes: ".gitkeep"
Source: "laragon\www\inlislite33\public\*"; DestDir: "{app}\www\inlislite33\public"; Flags: ignoreversion recursesubdirs createallsubdirs
Source: "laragon\www\inlislite33\vendor\*"; DestDir: "{app}\www\inlislite33\vendor"; Flags: ignoreversion recursesubdirs createallsubdirs
Source: "laragon\www\inlislite33\writable\*"; DestDir: "{app}\www\inlislite33\writable"; Flags: ignoreversion recursesubdirs createallsubdirs
Source: "laragon\www\inlislite33\composer.json"; DestDir: "{app}\www\inlislite33"; Flags: ignoreversion
Source: "laragon\www\inlislite33\composer.lock"; DestDir: "{app}\www\inlislite33"; Flags: ignoreversion
Source: "laragon\www\inlislite33\spark"; DestDir: "{app}\www\inlislite33"; Flags: ignoreversion
Source: "laragon\www\inlislite33\preload.php"; DestDir: "{app}\www\inlislite33"; Flags: ignoreversion
Source: "laragon\www\inlislite33\env.sample"; DestDir: "{app}\www\inlislite33"; Flags: ignoreversion
Source: "laragon\www\inlislite33\change.log"; DestDir: "{app}\www\inlislite33"; Flags: ignoreversion
Source: "laragon\www\inlislite33\LICENSE"; DestDir: "{app}\www\inlislite33"; Flags: ignoreversion
Source: "laragon\www\inlislite33\README.md"; DestDir: "{app}\www\inlislite33"; Flags: ignoreversion

; =================== DATABASE SQL ===================
Source: "inlislite_v33.sql"; DestDir: "{app}\www\inlislite33\app\Database"; DestName: "inlislite_v33.sql"; Flags: ignoreversion

; =================== INSTALLER SUPPORT FILES ===================
Source: "env-template.txt"; DestDir: "{app}"; Flags: ignoreversion
Source: "post-install.ps1"; DestDir: "{app}"; Flags: ignoreversion
Source: "start.bat"; DestDir: "{app}"; Flags: ignoreversion

; ─── SHORTCUTS ───

[Icons]
Name: "{commondesktop}\INLISLite v3.3"; Filename: "{app}\start.bat"; WorkingDir: "{app}"; Comment: "Jalankan INLISLite v3.3"; IconFilename: "{app}\laragon.exe"
Name: "{commonprograms}\INLISLite v3.3\Jalankan INLISLite"; Filename: "{app}\start.bat"; WorkingDir: "{app}"; IconFilename: "{app}\laragon.exe"
Name: "{commonprograms}\INLISLite v3.3\Buka Folder Aplikasi"; Filename: "{app}\www\inlislite33"; IconFilename: "{app}\laragon.exe"
Name: "{commonprograms}\INLISLite v3.3\Uninstall INLISLite"; Filename: "{uninstallexe}"

; ─── POST-INSTALL ───

[Run]
; Jalankan post-install script (sebagai admin, window visible)
Filename: "powershell.exe"; Parameters: "-ExecutionPolicy Bypass -File ""{app}\post-install.ps1"""; WorkingDir: "{app}"; Flags: runascurrentuser runhidden; Description: "Konfigurasi database dan shortcut..."
; Setelah selesai, tampilkan opsi untuk langsung start
Filename: "{app}\start.bat"; WorkingDir: "{app}"; Description: "Jalankan INLISLite sekarang"; Flags: postinstall nowait skipifsilent shellexec

; ─── CLEANUP ───

[UninstallRun]
; Hentikan Laragon sebelum uninstall
Filename: "taskkill.exe"; Parameters: "/F /IM laragon.exe"; Flags: runhidden skipifdoesntexist

[UninstallDelete]
Type: files; Name: "{app}\www\inlislite33\.env"

; ─── MESSAGES ───

[Messages]
WelcomeLabel1=Selamat Datang di Instalasi INLISLite v3.3
WelcomeLabel2=Installer ini akan memasang INLISLite v3.3 beserta Laragon (Apache + MySQL + PHP) ke komputer Anda.%n%nPastikan tidak ada aplikasi lain yang menggunakan port 80 dan 3306.
FinishedHeadingLabel=Instalasi INLISLite v3.3 Selesai
FinishedLabel=INLISLite v3.3 berhasil diinstall!%n%nKlik "Jalankan INLISLite sekarang" untuk langsung memulai, atau buka shortcut di Desktop nanti.%n%nLogin:%n  Username: admin%n  Password: P@ssw0rd

; ─── CODE ───

[Code]
function IsAppAlreadyInstalled: Boolean;
begin
  Result := DirExists(ExpandConstant('{app}\www\inlislite33'));
end;

function InitializeSetup: Boolean;
begin
  Result := True;
  if IsWin64 then
    Result := True
  else
  begin
    MsgBox('INLISLite v3.3 membutuhkan Windows 64-bit (10/11).' + #13#10 +
           'Sistem operasi Anda tidak didukung.', mbError, MB_OK);
    Result := False;
  end;
end;

procedure CurStepChanged(CurStep: TSetupStep);
begin
  if CurStep = ssPostInstall then
  begin
    // Beri waktu untuk post-install.ps1 menyelesaikan tugasnya
  end;
end;
