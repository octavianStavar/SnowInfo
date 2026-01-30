# SQL Import Guide

## Instrucțiuni pentru Importarea Bazei de Date

### Opțiune 1: Folosind phpMyAdmin
1. Deschide phpMyAdmin în browser
2. Mergi la tab-ul "Import"
3. Selectează fișierul `snowinfo.sql`
4. Apasă "Go" pentru a importa

### Opțiune 2: Folosind Command Line (MySQL Client)
```bash
mysql -u root -p < snowinfo.sql
```

Dacă ai parolă:
```bash
mysql -u root -p<password> < snowinfo.sql
```

### Opțiune 3: Prin MySQL Workbench
1. Deschide MySQL Workbench
2. Mergi la File > Open SQL Script
3. Selectează `snowinfo.sql`
4. Apasă Execute

---

## Verificare Post-Import
După import, trebuie să vezi 6 tabele:
- `users`
- `slopes`
- `images`
- `weather_data`

Și următoarele date inițiale:
- 6 pârtii din România
- 3 imagini pentru carusel
- Condiții meteo pentru fiecare pârtie

---

## Configurare .env
Nu uita să copiezi `.env.example` la `.env` și să completezi:

```
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=
DB_NAME=snowinfo
```
