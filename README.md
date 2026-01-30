# ❄️ SnowInfo - Platformă Pârtii de Schi România

Platformă web pentru informații despre pârtiile de schi din România, dezvoltată cu PHP, MySQL și Bootstrap.

## 📋 Cerințe Sistem

- **PHP**: 7.4 sau mai nou
- **MySQL**: 5.7 sau mai nou
- **Apache**: 2.4 sau mai nou
- **XAMPP**: Recomandat pentru dezvoltare locală

## 🚀 Instalare

### 1. Clone Repository
```bash
git clone [repository-url]
cd SnowInfo
```

### 2. Configurare Bază de Date
```bash
# Pornește XAMPP și serviciile Apache + MySQL

# Importă schema bazei de date
mysql -u root -p < database/snowinfo.sql
```

### 3. Configurare Conexiune
Creează fișier `.env` în root (bazat pe `.env.example`):
```
DB_HOST=localhost
DB_NAME=snowinfo
DB_USER=root
DB_PASS=
SITE_URL=http://localhost/SnowInfo
SITE_NAME=SnowInfo
```

### 4. Acces Aplicație
Deschide în browser: `http://localhost/SnowInfo`

## 📁 Structura Proiectului

```
SnowInfo/
├── index.php                  # Punct de intrare principal
├── .env                       # Configurare (nu se face commit)
├── .env.example              # Template configurare
│
├── src/                      # Logica aplicației
│   ├── bootstrap.php         # ⭐ Încărcare automată dependențe
│   ├── config/
│   │   └── database.php      # Configurare conexiune DB
│   └── models/
│       ├── User.php          # Model utilizatori
│       ├── Slope.php         # Model pârtii
│       └── Image.php         # Model imagini
│
├── views/                    # Template-uri HTML/PHP
│   ├── home.php             # Pagina principală
│   ├── slopes.php           # Lista pârtii
│   ├── slope-details.php    # Detalii pârtie
│   ├── gallery.php          # Galerie foto
│   ├── about.php            # Despre
│   ├── login.php            # Autentificare
│   ├── registration.php     # Înregistrare
│   ├── profile.php          # Profil utilizator
│   ├── actions/
│   │   └── logout.php       # Deconectare
│   ├── layouts/
│   │   ├── header.php       # Header comun
│   │   ├── navigation.php   # Meniu navigare
│   │   └── footer.php       # Footer comun
│   └── admin/
│       └── add-images.php   # Adăugare imagini (admin)
│
├── public/                   # Resurse publice
│   ├── css/
│   │   └── style.css        # Stiluri custom
│   ├── js/
│   │   ├── carousel.js      # Logica carusel
│   │   └── validation.js    # Validare formulare
│   └── images/
│       ├── carousel/        # Imagini carusel hero
│       └── slopes/          # Imagini pârtii
│
├── database/
│   └── snowinfo.sql         # Schema bază de date
│
└── PREZENTARE-OVERLEAF.tex  # Prezentare proiect (LaTeX)
```

## 🏗️ Arhitectură

### Model-View Pattern (simplificat)

- **Models** (`src/models/`): Logica de business și interacțiune cu DB
- **Views** (`views/`): Template-uri pentru afișare
- **Bootstrap** (`src/bootstrap.php`): Încărcare automată și configurare globală

### Flux de Lucru

1. Utilizatorul accesează o pagină (ex: `views/slopes.php`)
2. Pagina include `bootstrap.php` care:
   - Setează encoding UTF-8
   - Pornește sesiunea
   - Conectează la baza de date
   - Încarcă automat modelele necesare
3. Pagina folosește modelele pentru a obține date
4. Template-ul afișează datele

### Funcții Helper (din bootstrap.php)

```php
// Redirecționare
redirect($url);

// Curățare input
$clean = sanitize($input);

// Verificare autentificare
if (isLoggedIn()) { ... }

// Obține utilizator curent
$user = getCurrentUser();
```

## 🗄️ Baza de Date

### Tabele Principale

#### 1. **users** - Utilizatori
- id, username, email, password (hash bcrypt)
- full_name, created_at

#### 2. **slopes** - Pârtii
- id, name, location, altitude, difficulty
- length, status, description, created_at

#### 3. **images** - Imagini
- id, slope_id (FK), type, filename
- caption, upload_date

### Relații
- **slopes** 1:N **images** (o pârtie poate avea multiple imagini)

## 🔐 Securitate

- ✅ Parole hash-uite cu **Bcrypt**
- ✅ **Prepared Statements** (anti SQL Injection)
- ✅ Sanitizare input cu `htmlspecialchars()`
- ✅ Validare date pe server-side
- ✅ Sesiuni securizate

## 🎨 Tehnologii Folosite

### Frontend
- HTML5
- CSS3 (custom + responsive)
- Bootstrap 5.3
- JavaScript (ES6+)
- Font Awesome 6

### Backend
- PHP 7.4+
- MySQL 8.0
- PDO pentru baza de date

### Development
- XAMPP (Apache + MySQL + PHP)
- Git pentru version control
- phpMyAdmin pentru administrare DB

## 📄 Pagini Disponibile

### Publice
- **Home** (`/views/home.php`) - Pagina principală cu hero section
- **Pârtii** (`/views/slopes.php`) - Lista pârtii cu filtrare
- **Detalii Pârtie** (`/views/slope-details.php?id=X`) - Informații complete
- **Galerie** (`/views/gallery.php`) - Galerie foto
- **Despre** (`/views/about.php`) - Despre platformă

### Autentificare
- **Login** (`/views/login.php`) - Autentificare
- **Register** (`/views/registration.php`) - Înregistrare cont nou
- **Profil** (`/views/profile.php`) - Profil utilizator (necesită login)

### Admin
- **Add Images** (`/views/admin/add-images.php`) - Adăugare imagini

## 🌟 Funcționalități Principale

### Pentru Utilizatori
- ✅ Vizualizare pârtii (10 pârtii din 6 regiuni)
- ✅ Filtrare după: dificultate, status, locație
- ✅ Informații detaliate: altitudine, lungime, status
- ✅ Galerie foto cu carusel
- ✅ Înregistrare și autentificare
- ✅ Profil utilizator

### Pentru Dezvoltatori
- ✅ Cod organizat și comentat
- ✅ Arhitectură modulară
- ✅ Autoloading clase
- ✅ Funcții helper reutilizabile
- ✅ Design responsive
- ✅ Encoding UTF-8 pentru diacritice

## 📊 Date în Baza de Date

### 10 Pârtii din România:
1. **Poiana Brașov - Bradul** (Brașov)
2. **Poiana Brașov - Subteleferic** (Brașov)
3. **Sinaia - Cota 1400** (Prahova)
4. **Sinaia - Cota 2000** (Prahova)
5. **Bâlea Lac** (Sibiu)
6. **Păltiniș - Arena Platos** (Sibiu)
7. **Straja - Lupeni** (Hunedoara)
8. **Semenic - Vârmaga** (Caraș-Severin)
9. **Cavnic - Complexul Igniș** (Maramureș)
10. **Arena Platos - Predeal** (Brașov)

## 🐛 Debugging

### Erori comune:

**Eroare conexiune bază de date:**
```
Verifică credențialele în .env
Asigură-te că MySQL este pornit în XAMPP
```

**Pagina albă (White Screen):**
```
Activează error reporting în php.ini:
display_errors = On
error_reporting = E_ALL
```

**Probleme cu diacriticele:**
```
Verifică că fișierul este salvat cu encoding UTF-8
Verifică că baza de date folosește utf8mb4_unicode_ci
```

## 📝 To-Do (Îmbunătățiri Viitoare)

- [ ] Sistem de administrare complet
- [ ] Verificare rol admin
- [ ] API REST pentru aplicații mobile
- [ ] Export date (PDF, Excel)
- [ ] Comentarii și review-uri pentru pârtii
- [ ] Sistem de favorite/wishlist
- [ ] Notificări email
- [ ] Cache pentru performanță
- [ ] Unit tests

## 👨‍💻 Autor

Proiect DAW (Dezvoltare Aplicații Web) - 2026

## 📄 Licență

Acest proiect este dezvoltat în scop educațional.
