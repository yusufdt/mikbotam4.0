# MIKBOTAM 4.0 MOD by DT NETWORK

Panel kontrol voucher hotspot MikroTik berbasis PHP + Telegram Bot.
Tampilan dark/light dashboard dengan tombol pengalih tema (default: **light**).

Panduan ini ditujukan untuk memasang aplikasi dari nol di server baru, sampai aplikasi bisa dipakai.
<img width="1270" height="643" alt="image" src="https://github.com/user-attachments/assets/ddb0bd3e-5574-40be-b92e-0bffc1a09c21" />
<img width="1895" height="773" alt="image" src="https://github.com/user-attachments/assets/dad77eb2-b4a6-42ce-a177-48056b7fadbc" />



---

## 1. Kebutuhan

### Server
- Linux (Debian/Ubuntu disarankan), minimal 1 CPU / 1 GB RAM.
- Web server: **Apache 2.4** (atau Nginx).
- PHP **7.4** (versi yang diuji). PHP 8.x **belum diuji** — sebaiknya pakai 7.4.
- Database: **MariaDB 10.2+** atau MySQL 5.7+.
- Akses internet keluar (HTTPS) untuk `api.telegram.org`.
- Nama domain atau IP publik (wajib HTTPS jika ingin memakai fitur **Set Webhook** Telegram).

### Ekstensi PHP wajib
| Ekstensi | Fungsi |
|---|---|
| `pdo_mysql` / `mysqli` | Koneksi database (Medoo memakai PDO) |
| `curl` | Kirim pesan/foto & set webhook Telegram |
| `mbstring` | Encoding teks |
| `gd` | Pemrosesan gambar |
| `openssl` | HTTPS |
| `session` | Login (aktif by default) |

Setting PHP yang perlu diperhatikan:
- `allow_url_fopen = On` (beberapa fungsi Telegram memakai `file_get_contents()`).
- `upload_max_filesize` dan `post_max_size` disesuaikan jika ingin upload foto broadcast.

### External
- **Bot Telegram** dari [@BotFather](https://t.me/BotFather) (token + username bot).
- **Router MikroTik** dengan layanan API aktif (default port `8728`) dan user API.
- Akun GitHub untuk meng-clone repository **private** ini (PAT/SSH key).

---

## 2. Instalasi paket server (Debian/Ubuntu)

```bash
sudo apt update
sudo apt install -y apache2 mariadb-server git \
    php php-cli php-mysql php-curl php-mbstring php-gd php-xml php-zip

sudo systemctl enable --now apache2 mariadb
sudo mysql_secure_installation
```

> Jika sistem Anda tidak menyediakan PHP 7.4 langsung, tambahkan repository
> `ondrej/php` atau sesuaikan paket dengan versi PHP yang tersedia.

Cek versi dan ekstensi:

```bash
php -v
php -m | grep -iE 'pdo_mysql|mysqli|curl|mbstring|gd|openssl|session'
```

---

## 3. Ambil kode aplikasi

Repository bersifat **private**. Siapkan PAT GitHub (repo scope) atau SSH key, lalu:

```bash
cd /var/www/html
sudo git clone https://github.com/yusufdt/mikbotam4.0.git mikbotam
cd mikbotam
```

Atau bila SSH key sudah terdaftar di GitHub:

```bash
sudo git clone git@github.com:yusufdt/mikbotam4.0.git mikbotam
```

Struktur penting:

```
mikbotam/
├── index.php                 → redirect ke halaman login
├── admin/login.php           → login
├── pages/index.php           → dashboard operator
├── admin/index.php           → dashboard admin
├── config/
│   ├── system.config.php     → koneksi database (WAJIB diedit)
│   ├── mikbotam-4.0-fresh-install.sql → ★ gunakan ini untuk instalasi baru
│   ├── DB Mikbotam 4.0 MOD by DT NETWORK.sql → dump versi sebelumnya (arsip)
│   └── Newdatabase.sql       → dump alternatif lama
├── css/mikbotam-dark.css     → tema dark + light
├── js/mikbotam-theme.js      → penyimpan preferensi tema
├── js/mikbotam-connection.js → tes koneksi router
└── uploads/                  → folder upload (harus writable)
```

---

## 4. Buat database dan import

Masuk ke MariaDB:

```bash
sudo mysql
```

Jalankan (ganti nama DB/user/password sesuai kebutuhan):

```sql
CREATE DATABASE mikbotam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'mikbotam'@'localhost' IDENTIFIED BY 'GANTI_PASSWORD_KUAT';
GRANT ALL PRIVILEGES ON mikbotam.* TO 'mikbotam'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

Import **file instalasi bersih** (disarankan):

```bash
cd /var/www/html/mikbotam
mysql -u mikbotam -p mikbotam < config/mikbotam-4.0-fresh-install.sql
```

File ini berisi:
- 11 tabel dengan skema terbaru (`re_operating.prefix`, `st_mikbotam.prefix`, `st_mikbotam.Nama_bot`).
- Satu akun admin `admin` / `admin` dengan label versi `4.0 MOD by DT NETWORK`.
- **Tanpa** data voucher, reseller, transaksi, maupun bot lama.

> Alternatif (dump lama): `mysql -u mikbotam -p mikbotam < "config/DB Mikbotam 4.0 MOD by DT NETWORK.sql"`
> atau `mysql -u mikbotam -p mikbotam < config/Newdatabase.sql`.
> Nama database di dalam dump hanya komentar; tidak ada perintah `CREATE DATABASE`,
> jadi aman diimport ke database dengan nama apa pun.

Verifikasi tabel:

```bash
mysql -u mikbotam -p mikbotam -e "SHOW TABLES;"
```

---

## 5. Edit koneksi database

Buka `config/system.config.php`:

```bash
sudo nano config/system.config.php
```

Ubah bagian ini sesuai database yang dibuat:

```php
$mikbotamdata = new medoo([
    'database_type' => 'mysql',
    'database_name' => 'mikbotam',          // nama database
    'server'        => 'localhost',         // host DB
    'username'      => 'mikbotam',          // user DB
    'password'      => 'GANTI_PASSWORD_KUAT',
    'charset'       => 'utf8'
]);
```

> Nilai bawaan file ini ditujukan untuk lingkungan lokal. **Ganti sebelum dipakai di server.**

---

## 6. Hak akses file

```bash
cd /var/www/html/mikbotam
sudo chown -R www-data:www-data .
sudo chmod 775 uploads
sudo chmod -R 755 .
```

Jika upload foto broadcast masih gagal, berikan izin sementara:

```bash
sudo chmod 777 uploads
```

Amankan dump SQL (jangan sampai bisa diunduh lewat browser):

```bash
sudo chown root:root config/*.sql
sudo chmod 600 config/*.sql
```

### Apache — blok akses folder config

Buat `/etc/apache2/conf-available/mikbotam.conf`:

```apache
<Directory "/var/www/html/mikbotam/config">
    Require all denied
</Directory>

<Directory "/var/www/html/mikbotam">
    Options -Indexes
    AllowOverride None
    Require all granted
</Directory>
```

Aktifkan:

```bash
sudo a2enconf mikbotam
sudo systemctl reload apache2
```

### Nginx — pengganti blok di atas

```nginx
location /config {
    deny all;
    return 403;
}
location / {
    try_files $uri $uri/ /index.php?$query_string;
}
```

Lalu `sudo systemctl reload nginx`.

---

## 7. Virtual host Apache (contoh)

`/etc/apache2/sites-available/mikbotam.conf`:

```apache
<VirtualHost *:80>
    ServerName mikbotam.example.com
    DocumentRoot /var/www/html/mikbotam

    <Directory /var/www/html/mikbotam>
        Options -Indexes +FollowSymLinks
        AllowOverride None
        Require all granted
    </Directory>
</VirtualHost>
```

Aktifkan site, lalu amankan dengan HTTPS (wajib untuk webhook Telegram):

```bash
sudo a2ensite mikbotam.conf
sudo apache2ctl configtest
sudo systemctl reload apache2
sudo apt install -y certbot python3-certbot-apache
sudo certbot --apache -d mikbotam.example.com
```

Untuk instalasi tanpa domain, cukup buka `http://IP_SERVER/mikbotam/`.

---

## 8. Login pertama

Buka:

```
http://IP_SERVER/mikbotam/
```

atau

```
https://mikbotam.example.com/
```

- Username: `admin`
- Password: `admin`

Setelah login, admin diarahkan ke halaman **Pengaturan Bot & Router**.

**Langsung ganti password default:**
- Menu **Pengaturan → Bot & Router → Pengaturan Login** (admin)
- Isi username/password baru, lalu klik **Simpan**.

Operator juga bisa mengganti passwordnya melalui menu akun di panel.

---

## 9. Isi pengaturan bot & router

Menu: **Pengaturan → Bot & Router**.

| Kolom | Isi |
|---|---|
| IP MikroTik | IP router yang bisa dijangkau dari server |
| Port | `8728` (API) atau port API lain |
| Username / Password | User API MikroTik |
| Nama Router | Nama router (bebas) |
| DNS Hotspot | Domain hotspot untuk voucher |
| Token Bot | Token dari @BotFather |
| Username Bot | Username bot tanpa `@` |
| Nama Bot | Nama tampilan bot (sapaan `/start`) |
| Username Owner / ID Telegram Owner | Akun yang menerima notifikasi |

Klik **Tes Koneksi**. Hasil akan tampil sebagai:
- **Terhubung** → koneksi API berhasil.
- **Gagal terhubung** → periksa IP, port, username, password, dan firewall.

Klik **Simpan** setelah semua terisi.

---

## 10. Siapkan MikroTik

Lewat terminal RouterOS (WinBox → New Terminal, atau SSH):

```routeros
/ip service set api port=8728 disabled=no
/user add name=mikbotam group=full password="PASSWORD_KUAT"
/ip firewall filter add chain=input protocol=tcp dst-port=8728 \
    src-address=IP_SERVER/32 action=accept place-before=0 \
    comment="Allow API dari panel Mikbotam"
```

> Gunakan group dengan hak sesedikit mungkin jika tidak memerlukan `full`.
> Jika memakai API SSL (`8729`), aktifkan `api-ssl` dan masukkan port tersebut di panel.

Cek dari server:

```bash
nc -zv IP_ROUTER 8728
```

Lalu klik **Tes Koneksi** di panel sampai muncul status **Terhubung**.

---

## 11. Siapkan Telegram Bot

1. Chat [@BotFather](https://t.me/BotFather), kirim `/newbot`, ikuti instruksi.
2. Salin **token** dan **username bot**.
3. Masukkan keduanya di menu **Pengaturan → Bot & Router**, simpan.
4. Tambahkan bot ke grup/channel jika diperlukan.
5. Buka menu **Pengaturan → Webhook Telegram** → **Set webhook**.

URL webhook otomatis dibentuk menjadi:

```
https://mikbotam.example.com/mikbotam/Saldo/Core.php
```

> Telegram hanya menerima webhook HTTPS. Jika belum punya HTTPS, fitur webhook
> belum bisa dipakai (pesan biasa melalui polling bot masih dapat diuji).

> Kolom **URL to Bot** kini diisi otomatis dengan tepat satu skema `https://`
> dan diakhiri `/Saldo/Core.php`. Jika muncul `400 Bad Request: url is invalid`,
> gunakan URL dari kolom tersebut dan pastikan domain dapat diakses publik
> dengan sertifikat HTTPS yang valid. Token juga dipangkas spasinya sebelum
> dikirim ke Telegram.

Cek status webhook dengan tombol yang tersedia di menu tersebut, atau buka:

```
https://api.telegram.org/bot<TOKEN>/getWebhookInfo
```

---

## 12. Tampilan & tema

- Tema awal: **light**.
- Tombol pengalih tema ada di kanan atas topbar (panel/admin).
- Di halaman login/lupa password dibuat tombol mengambang otomatis.
- Pilihan disimpan di `localStorage` browser, tetap bertahan setelah refresh/login.
- Animasi dihormati pengaturan `prefers-reduced-motion`.

Jika tema terasa "kaku" setelah upgrade, lakukan hard refresh (`Ctrl+F5`) agar CSS/JS terbaru termuat.

---

## 13. Checklist selesai instalasi

- [ ] `php -v` menunjukkan PHP 7.4 dan ekstensi lengkap.
- [ ] Database `mikbotam` berisi tabel hasil import.
- [ ] `config/system.config.php` berisi kredensial DB yang benar.
- [ ] Halaman `http://IP/mikbotam/` menampilkan login.
- [ ] Login `admin` berhasil dan password default sudah diganti.
- [ ] Menu **Pengaturan → Bot & Router → Tes Koneksi** menampilkan **Terhubung**.
- [ ] Token & username bot tersimpan.
- [ ] Webhook Telegram aktif (jika memakai HTTPS).
- [ ] `uploads/` writable; dump SQL mengembalikan `403` saat diakses langsung.
- [ ] Dashboard menampilkan statistik, riwayat transaksi, dan kesehatan router.

---

## 14. Pemecahan masalah

| Gejala | Penyebab umum | Solusi |
|---|---|---|
| Halaman kosong / "database error" | Kredensial di `system.config.php` salah | Cek nama DB, user, password, host |
| `Access denied for user` | User DB belum dibuat / grant salah | Ulangi `CREATE USER` + `GRANT` |
| Login gagal setelah import | Tabel `mikhbotam_id` kosong/berbeda | Import ulang dump SQL |
| Tes koneksi Gagal terhubung | API MikroTik mati / firewall / salah port | Cek `/ip service print`, `nc -zv`, firewall |
| Foto broadcast gagal upload | `uploads/` tidak writable | `chmod 775`/`777 uploads` |
| Webhook gagal di-set | URL bukan HTTPS / tidak publik | Pasang SSL, pastikan domain reachable |
| **Set webhook error 400** | URL dobel `https://`, token berspasi, atau sertifikat HTTPS invalid | Gunakan URL otomatis di kolom **URL to Bot**; pastikan token tanpa spasi dan HTTPS publik valid. Detail error kini ditampilkan di halaman webhook |
| Telegram tidak membalas | Token salah / bot diblokir | Cek token di BotFather, `getWebhookInfo` |
| CSS lama muncul | Cache browser | Hard refresh / hapus cache |
| Dump SQL bisa diunduh | Web server tidak memblokir `config/` | Terapkan aturan Apache/Nginx di atas |

Log untuk diagnosis:

```bash
sudo tail -f /var/log/apache2/error.log
sudo journalctl -u mariadb -f
```

---

## 15. Backup & update

Simpan yang penting sebelum update kode:

```bash
cd /var/www/html/mikbotam
mysqldump -u mikbotam -p mikbotam > backup-db-$(date +%F).sql
tar czf backup-app-$(date +%F).tar.gz config uploads
```

Update dari GitHub (file `config/system.config.php`, `uploads/`, dan database tidak akan ditimpa selama tidak diedit di repo):

```bash
cd /var/www/html/mikbotam
sudo git pull
php -l config/system.database.php   # pastikan tidak ada error sintaks
sudo systemctl reload apache2
```

> Selalu backup database dan folder `config/` + `uploads/` sebelum `git pull`.

---

## 16. Catatan keamanan

- Ganti password admin/default **segera** setelah login pertama.
- Jangan simpan token GitHub di file repo atau `.git/config`; gunakan PAT sekali pakai atau SSH key.
- Batasi akses folder `config/` lewat web server, dan pertahankan `chmod 600` untuk `*.sql`.
- Gunakan HTTPS dan firewall untuk membatasi akses ke port API MikroTik.
- Jangan mempublikasikan dump SQL, token bot, atau kredensial database.

---

**Versi:** 4.0 MOD by DT NETWORK  
**Lisensi/kredit:** lihat file `BACA INI DULU !!!.txt`.
