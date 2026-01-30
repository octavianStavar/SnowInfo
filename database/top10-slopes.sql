-- Top 10 Pârtii de Schi din România
-- Bazat pe informații de la iturist.ro
-- Actualizat: 30 Ianuarie 2026

-- Setăm encoding-ul corect pentru caractere românești
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- Dezactivăm verificarea cheilor externe temporar
SET FOREIGN_KEY_CHECKS = 0;

-- Ștergem datele existente din slopes
TRUNCATE TABLE slopes;

-- Reactivăm verificarea cheilor externe
SET FOREIGN_KEY_CHECKS = 1;

-- Inserăm Top 10 Pârtii de Schi din România

-- 1. Poiana Brașov - Bradul (cea mai lungă din Poiana Brașov)
INSERT INTO slopes (name, location, altitude, difficulty, length, status, description) VALUES
('Poiana Brașov - Bradul', 'Poiana Brașov, Brașov', 1030, 'Medie', 2.9, 'Deschisă',
'Cea mai lungă pârtie din Poiana Brașov, telecabină modernă. Nivel mediu cu vedere spectaculoasă asupra orașului Brașov și împrejurimi. Perfectă pentru schiori intermediari.');

-- 2. Poiana Brașov - Subteleferic (nivel avansat)
INSERT INTO slopes (name, location, altitude, difficulty, length, status, description) VALUES
('Poiana Brașov - Subteleferic', 'Poiana Brașov, Brașov', 1030, 'Grea', 2.0, 'Deschisă',
'Nivel avansat, una dintre cele mai provocatoare pârtii din Poiana Brașov. Porțiuni abrupte și tehnice. Recomandată schiorilor experimentați cu tehnică bună.');

-- 3. Bâlea Lac (cea mai înaltă din România!)
INSERT INTO slopes (name, location, altitude, difficulty, length, status, description) VALUES
('Bâlea Lac', 'Transfăgărășan, Sibiu', 2034, 'Grea', 1.5, 'Închisă',
'Cea mai înaltă pârtie din România! Altitudine 2034-2505m. Nivel avansat cu peisaj spectaculos. Accesibilă doar în sezonul de iarnă prin telecabină.');

-- 4. Sinaia - Cota 1400
INSERT INTO slopes (name, location, altitude, difficulty, length, status, description) VALUES
('Sinaia - Cota 1400', 'Sinaia, Prahova', 1400, 'Medie', 1.8, 'Deschisă',
'Pârtie populară apropiată de oraș, facilități moderne. Nivel mediu, deservită de telecabină rapidă. Ideală pentru weekend-uri și sejururi scurte.');

-- 5. Sinaia - Cota 2000
INSERT INTO slopes (name, location, altitude, difficulty, length, status, description) VALUES
('Sinaia - Cota 2000', 'Sinaia, Prahova', 2000, 'Grea', 2.2, 'Deschisă',
'Cea mai înaltă din Sinaia, panoramă excepțională asupra Văii Prahovei. Nivel avansat cu porțiuni tehnice. Experiență de neuitat la peste 2000m altitudine.');

-- 6. Păltiniș - Arena Platos
INSERT INTO slopes (name, location, altitude, difficulty, length, status, description) VALUES
('Păltiniș - Arena Platos', 'Păltiniș, Sibiu', 1440, 'Ușoară', 1.2, 'Deschisă',
'Ideală pentru începători și familii. Zonă largă și prietenoasă, perfectă pentru primii pași la schi. Atmosferă liniștită și relaxantă în inima Transilvaniei.');

-- 7. Straja - Lupeni
INSERT INTO slopes (name, location, altitude, difficulty, length, status, description) VALUES
('Straja - Lupeni', 'Lupeni, Hunedoara', 1450, 'Medie', 2.0, 'Deschisă',
'Pârtie modernă cu telecabină de 6 locuri, prețuri accesibile. Nivel mediu, potrivită pentru schiori intermediari. Una dintre cele mai bune opțiuni calitate-preț din România.');

-- 8. Arena Platos - Predeal
INSERT INTO slopes (name, location, altitude, difficulty, length, status, description) VALUES
('Arena Platos - Predeal', 'Predeal, Brașov', 1100, 'Medie', 1.0, 'Deschisă',
'Iluminare nocturnă, schi seara. Nivel mediu, accesibilă din centrul orașului. Perfectă pentru după-amiezile și serile de schi în orașul cel mai înalt din România.');

-- 9. Semenic - Vârmaga
INSERT INTO slopes (name, location, altitude, difficulty, length, status, description) VALUES
('Semenic - Vârmaga', 'Semenic, Caraș-Severin', 1447, 'Grea', 2.0, 'Parțial deschisă',
'Peisaj spectaculos în Munții Banatului. Nivel avansat cu trasee tehnice. Zonă mai puțin aglomerată, perfectă pentru schiori care caută liniște și natură sălbatică.');

-- 10. Cavnic - Complexul Igniș
INSERT INTO slopes (name, location, altitude, difficulty, length, status, description) VALUES
('Cavnic - Complexul Igniș', 'Cavnic, Maramureș', 1200, 'Medie', 1.5, 'Deschisă',
'Atmosferă autentică maramureșeană. Nivel mediu cu facilități moderne. Experiență completă: schi + cultura și gastronomia tradițională maramureșeană.');

-- Actualizăm contorul de auto-increment
ALTER TABLE slopes AUTO_INCREMENT = 11;

-- Verificare: Afișăm toate pârtiile
SELECT id, name, location, altitude, difficulty, length, status FROM slopes ORDER BY altitude DESC;
