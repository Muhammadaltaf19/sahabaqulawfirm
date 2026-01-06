# ⚡ Quick Fix: Laravel Pint Error

## 🔴 Masalah
**Error:** "Executable not readable or lacks permissions for Laravel Pint"

## ✅ Solusi Cepat (3 Langkah)

### Langkah 1: Install Laravel Pint
Buka terminal di folder project dan jalankan:

```bash
composer install
```

Atau jika sudah terinstall, update saja:
```bash
composer update laravel/pint
```

**Tunggu sampai selesai!** Ini akan menginstall Pint ke `vendor/bin/pint.bat`

---

### Langkah 2: Verifikasi Pint Terinstall
Cek apakah file sudah ada:

```bash
# Di PowerShell
dir vendor\bin\pint*

# Atau test langsung
php vendor/bin/pint --version
```

Jika muncul versi Pint, berarti sudah terinstall ✅

---

### Langkah 3: Reload VS Code
1. Tekan `Ctrl + Shift + P`
2. Ketik: **"Developer: Reload Window"**
3. Tekan Enter

Extension akan otomatis detect Pint setelah reload.

---

## 🎯 File yang Sudah Dibuat

Saya sudah membuat:
- ✅ `pint.json` - Konfigurasi Pint
- ✅ `.vscode/settings.json` - Konfigurasi extension

Tinggal install Pint dengan `composer install` dan reload VS Code!

---

## 🆘 Masih Error?

Jika setelah `composer install` masih error:

1. **Cek apakah file ada:**
   ```bash
   dir vendor\bin\pint*
   ```

2. **Jika tidak ada, install manual:**
   ```bash
   composer require --dev laravel/pint
   ```

3. **Set path manual di VS Code Settings:**
   - Tekan `Ctrl + ,`
   - Cari "laravel pint"
   - Set "Laravel Pint: Executable" ke:
     ```
     C:\laragon\www\sahabaqulawfirm\vendor\bin\pint.bat
     ```

---

**Selamat! Pint sudah siap digunakan 🎉**


