# SnowInfo - Platformă pentru Starea Pârtiilor din România ⛷️

## 📝 Descriere
SnowInfo este o platformă interactivă care prezintă informații actualizate despre pârtiile de schi din România. 
Utilizatorii se pot înregistra, se pot loga și pot vizualiza detalii complete despre **Top 10 pârtii** din diverse regiuni, condiții meteo și galeria foto.

## ✨ Caracteristici
- ✅ **Top 10 Pârtii** din România (Brașov, Sinaia, Păltiniș, Straja, Predeal, Semenic, Cavnic, Bâlea Lac)
- ✅ Înregistrare și autentificare utilizatori
- ✅ Afișare pârtii cu informații detaliate (altitudine, dificultate, lungime, status)
- ✅ Filtrare pârtii după dificultate, status și locație
- ✅ Galerie foto spectaculoasă
- ✅ Profiluri utilizator personalizate
- ✅ **Diacritice românești 100% corecte** (UTF-8) ✓
- ✅ Design responsive (mobile-friendly)

## 🏔️ Pârtii Incluse

1. **Poiana Brașov - Bradul** (1030m, Medie, 2.9km) - *Cea mai lungă*
2. **Poiana Brașov - Subteleferic** (1030m, Grea, 2.0km)
3. **Bâlea Lac** (2034m, Grea, 1.5km) - *Cea mai înaltă din România!* ⭐
4. **Sinaia - Cota 1400** (1400m, Medie, 1.8km)
5. **Sinaia - Cota 2000** (2000m, Grea, 2.2km)
6. **Păltiniș - Arena Platos** (1440m, Ușoară, 1.2km)
7. **Straja - Lupeni** (1450m, Medie, 2.0km)
8. **Arena Platos - Predeal** (1100m, Medie, 1.0km)
9. **Semenic - Vârmaga** (1447m, Grea, 2.0km)
10. **Cavnic - Complexul Igniș** (1200m, Medie, 1.5km)

## 🛠️ Cerințe Tehnice
- PHP 7.4+
- MySQL 5.7+ sau MariaDB
- Apache cu mod_rewrite activat
- XAMPP (recomandat pentru Windows)
- Browser modern (Chrome, Firefox, Safari, Edge)

## 🚀 Setup și Instalare

### 1. Creare Bază de Date
```bash
# Logare în MySQL
mysql -u root

# Creare database și import schema
CREATE DATABASE snowinfo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE snowinfo;
```

### 2. Import Schema
```bash
# Din terminal/PowerShell
Get-Content "database/snowinfo.sql" | mysql -u root snowinfo
```

### 3. Import Date Top 10 Pârtii
**Opțiunea A - Prin Browser (Recomandat):**
```
Accesează: http://localhost/SnowInfo/fix-db-direct.php
```

**Opțiunea B - Prin Terminal:**
```bash
Get-Content "database/top10-slopes.sql" | mysql -u root snowinfo
```

### 4. Configurare .env
Copiază variabilele de mediu:
```env
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=
DB_NAME=snowinfo
DB_PORT=3306
SITE_URL=http://localhost/SnowInfo
SITE_NAME=SnowInfo
ADMIN_EMAIL=admin@snowinfo.ro
```
SESSION_NAME=SNOWINFO_SESSION
SESSION_TIMEOUT=3600
```

### 4. Start Apache și MySQL
- Deschide XAMPP Control Panel
- Click "Start" pe Apache
- Click "Start" pe MySQL

### 5. Accesează Site-ul
```
http://localhost/SnowInfo/
```

## 📁 Structura Proiectului
```
SnowInfo/
├── .env                    # Configurație (variabile de mediu)
├── .env.example           # Exemplu .env
├── .htaccess              # URL Rewriting + UTF-8
├── .user.ini              # PHP UTF-8 config
├── index.php              # Entry point
├── README.md              # Acest fișier
│
├── database/
│   └── snowinfo.sql       # Schema și date inițiale
│
├── public/                # Fișiere statice
│   ├── css/
│   │   └── style.css      # Stiluri principale
│   ├── images/            # Imagini
│   └── js/
│       ├── carousel.js    # Slider carusel
│       └── validation.js  # Validare form-uri
│
├── src/                   # Cod sursă PHP
│   ├── config/
│   │   └── database.php   # Conexiune MySQL + setup
│   └── models/
│       ├── User.php       # Model utilizatori
│       ├── Slope.php      # Model pârtii
│       └── Image.php      # Model imagini
│
└── views/                 # Șabloane HTML
    ├── home.php           # Pagina principală
    ├── about.php          # Despre SnowInfo
    ├── slopes.php         # Lista pârtii
    ├── gallery.php        # Galerie foto
    ├── login.php          # Pagina login
    ├── registration.php   # Pagina înregistrare
    ├── profile.php        # Profil utilizator
    ├── slope-details.php  # Detalii pârtie
    ├── actions/
    │   └── logout.php     # Logout action
    └── layouts/
        ├── header.php     # HTML header
        ├── navigation.php # Meniu navigație
        └── footer.php     # Footer
```

## 🏔️ Pârtiile Incluse
1. **Poiana Brașov** - Cea mai modernă stație
2. **Bâlea Lac** - Cea mai înaltă pârtie (2.505 m)
3. **Semenic** - Pentru schiori avansați
4. **Păltiniș** - Pentru familii și începători
5. **Transalpina** - Zonele Museteaza și Urdele
6. **Piatra Arsă** - În Munții Nemira
7. **Rarău** - În Bucegieni, Suceava
8. **Postăvaru** - În Masivul Postăvaru

## 💻 Stack Tehnologic
- **Frontend**: HTML5, CSS3, Bootstrap 5, Font Awesome Icons, JavaScript vanilla
- **Backend**: PHP 7.4+, PDO (baza de date), Session management
- **Database**: MySQL 8.0, utf8mb4 charset
- **Server**: Apache 2.4+ cu mod_rewrite

## 🔐 Securitate
- ✅ Parole hash-uate cu bcrypt
- ✅ SQL Injection protection (prepared statements)
- ✅ XSS protection (htmlspecialchars)
- ✅ Session management secure
- ✅ UTF-8 encoding complet

## 📝 Utilizare

### Înregistrare Utilizator
1. Accesează pagina de înregistrare
2. Completează username, email, parola și nume complet
3. Apasă "Înregistrează-te"
4. Ești automat logat

### Vizualizare Pârtii
1. Navighează la pagina "Pârtii"
2. Filtrează după dificultate, status sau locație
3. Click pe pârtie pentru detalii complete

### Galerie Foto
1. Accesează tab-ul "Galerie"
2. Vezi imagini spectaculoase din pârtiile României

## 🐛 Troubleshooting

### Diacritice corupte în browser
- Verifica că encoding-ul browser-ului e UTF-8
- Ctrl+Shift+Delete pentru a goli cache-ul
- Ctrl+F5 pentru hard refresh

### Eroare de conexiune bază de date
- Verifica că MySQL rulează
- Verifica datele de conexiune în .env
- Asigură-te că baza de date SnowInfo există

### 404 Not Found
- Asigură-te că Apache are mod_rewrite activat
- Verifica .htaccess pentru sintaxă corectă

## 📦 Deployment

Pentru a deploya pe server live:
1. Upload toate fișierele pe server
2. Creează baza de date și importă schema
3. Configurează .env cu date server-ului
4. Asigură-te că folderul e scris de către web server
5. Accesează URL-ul site-ului

## 👨‍💻 Autori
Creat cu ❤️ pentru iubitorii de schi din România.

## 📄 Licență
Proiect educațional - Liber de folosit și modificat.
5. Detalii pârtie individuală
6. Galerie imagini
7. Design responsive cu Bootstrap

---
**Pentru mai multe detalii, consultă documentația din fiecare folder.**
