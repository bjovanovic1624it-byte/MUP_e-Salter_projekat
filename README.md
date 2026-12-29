# MUP e-Šalter — Sistem za elektronsko podnošenje zahteva za izdavanje ličnih dokumenata

## 1. Kratak opis projekta

**MUP e-Šalter** je web aplikacija razvijena u Laravel 12 okviru za elektronsko podnošenje zahteva građana za izdavanje ličnih dokumenata (pasoš, lična karta, vozačka dozvola, privremena vozačka dozvola, potvrda o mestu prebivališta i uverenje o državljanstvu Republike Srbije).

Aplikacija podržava tri kompletna slučaja upotrebe (detaljno opisana u [USECASE.md](USECASE.md)):
- **UC01 (Referentni slučaj upotrebe):** Registracija građanina, email verifikacija, prijava lozinkom i jednokratnim SMS PIN kodom, podnošenje zahteva za izdavanje pasoša, zakazivanje termina u policijskoj stanici, online plaćanje republičke administrativne takse i pregled potvrde.
- **UC02:** Promena jezika interfejsa (podrška za 18 jezika, uključujući srpski, ćirilicu, mađarski, engleski i dr.), podnošenje zahteva za ličnu kartu, izmena ličnih podataka u formularu, plaćanje i zakazivanje termina.
- **UC03:** Elektronska identifikacija kvalifikovanim elektronskim sertifikatom, podnošenje zahteva za izdavanje prve vozačke dozvole, otpremanje 3 obavezna dokumenta, zakazivanje termina, plaćanje i informacija o fizičkom dolasku u MUP.

Pored web interfejsa, aplikacija sadrži i zaštićeni **REST API** za resurs `/api/application-requests` sa potpunom proverom autentifikacije, validacije i vlasništva nad zahtevima.

---

## 2. Potrebni alati, verzije i zavisnosti

- **PHP:** `^8.2` (sa ekstenzijama `pdo_mysql` / `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`)
- **Composer:** `2.x`
- **Baza podataka:** MariaDB / MySQL (npr. putem XAMPP-a) ili SQLite 3
- **Git:** `2.x`
- **Node.js i npm:** opciono (Node `18+` / `20+`) ukoliko želite lokalno bildovanje Vite/Tailwind resursa (glavni Blade layout takođe koristi Bootstrap 5.3 i Bootstrap Icons)
- **Ključni PHP paketi (`composer.json`):**
  - `laravel/framework: ^12.0`
  - `pestphp/pest: ^3.8` i `pestphp/pest-plugin-laravel: ^3.2` (automatizovano testiranje)
  - `laravel/pint: ^1.24` (provera stila koda)
  - `laravel-shift/blueprint` (generisanje modela, migracija i kontrolera iz `draft.yaml`)

---

## 3. Postupak preuzimanja projekta

```bash
git clone https://github.com/bjovanovic1624it-byte/MUP_e-Salter_projekat.git
cd MUP_e-Salter_projekat
```

---

## 4. Postupak instaliranja zavisnosti

Instalacija PHP zavisnosti putem Composer-a:

```bash
composer install
```

*(Opciono)* Instalacija JavaScript/CSS zavisnosti:

```bash
npm install
```

---

## 5. Postupak konfigurisanja aplikacije i pripreme `.env` fajla

1. Kopirajte primer konfiguracionog fajla:

```bash
cp .env.example .env
```
*(Na Windows PowerShell-u: `Copy-Item .env.example .env`)*

2. Generišite aplikacioni ključ:

```bash
php artisan key:generate
```

3. Otvorite `.env` i podesite konekciju ka bazi podataka:
   - **Za MariaDB / MySQL (XAMPP podrazumevano):**
     ```env
     DB_CONNECTION=mariadb
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=laravel_git_projekat
     DB_USERNAME=root
     DB_PASSWORD=
     ```
     *(Potrebno je prethodno kreirati praznu bazu `laravel_git_projekat` u MariaDB/MySQL serveru.)*
   - **Za SQLite (najbrže pokretanje bez eksternog servera baze):**
     ```env
     DB_CONNECTION=sqlite
     ```
     *(Kreirajte prazan fajl `database/database.sqlite` i uklonite/zakomentarišite `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.)*

4. *(Opciono, za pregled otpremljenih dokumenata preko javnog diska)* Kreirajte simbolički link za storage:

```bash
php artisan storage:link
```

---

## 6. Postupak pripreme baze podataka i unošenja inicijalnih podataka

Pokrenite migracije i sve seedere (`UserSeeder`, `DocumentTypeSeeder`, `PoliceStationSeeder`, `ApplicationRequestSeeder`):

```bash
php artisan migrate --seed
```

Za potpuno resetovanje baze i ponovno punjenje početnim podacima:

```bash
php artisan migrate:fresh --seed
```

---

## 7. Postupak pripreme frontend resursa

Glavni korisnički interfejs (`resources/views/layouts/app.blade.php`) koristi Bootstrap 5.3, Bootstrap Icons i Flatpickr, pa radi odmah nakon pokretanja aplikacije. Ukoliko želite da pripremite Vite bundle:

```bash
npm run build
```

Za razvojni režim sa automatskim osvežavanjem frontend resursa:

```bash
npm run dev
```

---

## 8. Postupak pokretanja i zaustavljanja aplikacije

Pokretanje ugrađenog Laravel razvojnog servera:

```bash
php artisan serve
```

Aplikacija će biti dostupna na adresi: `http://127.0.0.1:8000`

Za **zaustavljanje** servera pritisnite `Ctrl + C` u terminalu u kojem je server pokrenut.

---

## 9. Podaci za prijavu demonstracionih korisnika

Nakon izvršavanja `php artisan migrate --seed`, u bazi su dostupni sledeći verifikovani korisnici:

| Uloga / Scenario | Ime i prezime | Email adresa | Lozinka | JMBG |
|---|---|---|---|---|
| UC01 (`citizen`, Pasoš) | Dejan Žarković | `dejan.zarkovic@example.com` | `password123` | `0101990710011` |
| UC02 (`citizen`, Lična karta, HU) | Ema Kovaćs | `ema.kovacs@example.com` | `password123` | `1505992805012` |
| UC03 (`citizen`, Vozačka dozvola) | Gavrilo Đorđević | `gavrilo.djordjevic@example.com` | `password123` | `2003998710045` |
| Administrator (`admin`) | MUP Administrator | `admin@mup.gov.rs` | `admin12345` | `0000000000001` |

- **Prijava lozinkom i SMS OTP kodom (`/logins/create`):** nakon unosa email adrese i lozinke, aplikacija u statusnoj poruci (i u `storage/logs/laravel.log`) prikazuje generisani 6-cifreni demo PIN kod za potvrdu na `/otps/create`.
- **Prijava kvalifikovanim sertifikatom (`/logins/certificate`):** izaberite ili unesite serijski broj sertifikata (npr. `CERT-RS-MUP-2026-0045`), potvrdite PIN checkbox i prijavite se direktno kao Gavrilo Đorđević.

---

## 10. Uputstvo za pokretanje automatizovanih testova i provere stila koda

Testovi koriste izolovanu SQLite in-memory bazu definisanu u `phpunit.xml` i ne menjaju produkcionu/razvojnu bazu.

- **Pokretanje svih testova:**
  ```bash
  php artisan test
  ```
- **Pokretanje pojedinačnog test fajla ili metode:**
  ```bash
  php artisan test tests/Unit/ApplicationRequestTest.php
  php artisan test tests/Feature/PassportReferenceUseCaseTest.php
  php artisan test tests/Feature/Http/Controllers/Api/ApplicationRequestApiControllerTest.php
  php artisan test --filter=it_generates_unique_request_number_for_each_new_application_request
  ```
- **Provera stila koda (Laravel Pint u režimu bez izmena):**
  ```bash
  ./vendor/bin/pint --test
  ```

---

## 11. Pregled REST API ruta (`Laravel Sanctum` + `/api/application-requests`)

REST API koristi **Laravel Sanctum** (`auth:sanctum` Bearer token autentifikaciju) i proveru vlasništva / administratorske uloge putem `ApplicationRequestPolicy`:

| HTTP metoda | Ruta | Kontroler i metoda | Opis |
|---|---|---|---|
| `POST` | `/api/login` | `AuthApiController@login` | Izdaje Sanctum Bearer token za verifikovanog korisnika (`throttle:5,1`) |
| `POST` | `/api/logout` | `AuthApiController@logout` | Poništava trenutni Sanctum token (`auth:sanctum`) |
| `GET` | `/api/user` | Closure | Vraća podatke trenutno prijavljenog API korisnika |
| `GET` | `/api/application-requests` | `ApplicationRequestApiController@index` | Lista zahteva prijavljenog korisnika (ili svih za admina) |
| `POST` | `/api/application-requests` | `ApplicationRequestApiController@store` | Kreiranje novog zahteva (`201 Created`, status `draft` ili `submitted`) |
| `GET` | `/api/application-requests/{application_request}` | `ApplicationRequestApiController@show` | Prikaz pojedinačnog zahteva (`200` / `403` / `404`) |
| `PUT` / `PATCH` | `/api/application-requests/{application_request}` | `ApplicationRequestApiController@update` | Izmena zahteva (`200` / `403` / `404` / `422`) |
| `DELETE` | `/api/application-requests/{application_request}` | `ApplicationRequestApiController@destroy` | Brisanje zahteva (`200` / `403` / `404`) |

Primer prijave i poziva iz Postman-a ili `curl`-a:

```bash
# 1. Dobijanje Bearer tokena
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"dejan.zarkovic@example.com","password":"password123"}'

# 2. Pristup zahtevima sa Bearer tokenom
curl http://127.0.0.1:8000/api/application-requests \
  -H "Accept: application/json" \
  -H "Authorization: Bearer <DOB_TOKEN>"
```

---

## 12. Licenca

Ovaj projekat je licenciran pod [MIT licencom](LICENSE).
