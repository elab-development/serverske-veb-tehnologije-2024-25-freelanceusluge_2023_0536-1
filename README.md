# Freelance Usluge — REST API

Serverska (backend) veb aplikacija za povezivanje freelancera i klijenata. Freelancer kreira profil sa veštinama, GitHub linkom i cenom rada; klijent objavljuje projekte i bira izvođača na osnovu prispelih ponuda (licitiranje).

---

## Sadržaj

- [Tehnologije](#tehnologije)
- [Funkcionalnosti](#funkcionalnosti)
- [Pokretanje projekta lokalno](#pokretanje-projekta-lokalno)
- [Struktura baze podataka](#struktura-baze-podataka)
- [Autentifikacija](#autentifikacija)
- [Pregled API ruta](#pregled-api-ruta)
- [Testiranje](#testiranje)

---

## Tehnologije

- **PHP 8.2** / **Laravel 12** — backend framework
- **SQLite** — baza podataka
- **Eloquent ORM** — rad sa bazom
- **Laravel Sanctum** — autentifikacija putem tokena
- **Postman** — testiranje API-ja

---

## Funkcionalnosti

- Registracija i prijava korisnika sa tri uloge: **klijent**, **freelancer**, **administrator**
- Kreiranje i upravljanje profilom freelancera (biografija, GitHub link, cena po satu, veštine, CV fajl)
- Objavljivanje, izmena i brisanje projekata od strane klijenta
- Slanje ponuda (licitiranje) na projekte od strane freelancera
- Prihvatanje ponude — transakciono ažuriranje statusa ponude, projekta i automatsko odbijanje ostalih ponuda
- Paginacija, filtriranje, pretraga i sortiranje liste projekata
- Prikaz javnih GitHub repozitorijuma freelancera (integracija sa GitHub API-jem)
- Konverzija budžeta projekta u druge valute (integracija sa Exchange Rate API-jem)
- Zaštita ruta po ulozi korisnika (role-based middleware)
- SSRF, SQL injection i password hashing zaštita

---

## Pokretanje projekta lokalno

### Preduslovi

- PHP >= 8.2
- Composer

### Koraci

1. **Klonirati repozitorijum**

   ```bash
   git clone https://github.com/elab-development/serverske-veb-tehnologije-2024-25-freelanceusluge_2023_0536-1.git
   cd serverske-veb-tehnologije-2024-25-freelanceusluge_2023_0536-1
   ```

2. **Instalirati zavisnosti**

   ```bash
   composer install
   ```

3. **Podesiti environment fajl**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Proveriti da `.env` sadrži:

   ```
   DB_CONNECTION=sqlite
   ```

4. **Kreirati SQLite bazu i pokrenuti migracije**

   ```bash
   touch database/database.sqlite
   php artisan migrate
   ```

5. **(Opciono) Popuniti bazu test podacima**

   ```bash
   php artisan migrate:fresh --seed
   ```

   Ovo kreira admin nalog (`admin@example.com`), nekoliko klijenata sa projektima, i freelancera sa profilima, veštinama i ponudama.

6. **Omogućiti pristup uploadovanim fajlovima**

   ```bash
   php artisan storage:link
   ```

7. **Pokrenuti server**

   ```bash
   php artisan serve
   ```

   Aplikacija je dostupna na `http://127.0.0.1:8000`, a API rute na `http://127.0.0.1:8000/api`.

---

## Struktura baze podataka

| Tabela | Opis |
|---|---|
| `users` | Korisnici sistema (klijent, freelancer, admin) |
| `profiles` | Profil freelancera (1:1 sa users) |
| `skills` | Dostupne veštine |
| `profile_skill` | Pivot tabela — veza profila i veština (M:N) |
| `projects` | Projekti koje objavljuju klijenti |
| `bids` | Ponude koje freelanceri šalju na projekte |
| `personal_access_tokens` | API tokeni (Laravel Sanctum) |

---

## Autentifikacija

Autentifikacija se vrši putem **Laravel Sanctum** tokena. Nakon registracije ili prijave, korisnik dobija token koji se prosleđuje u `Authorization` headeru za sve zaštićene rute:

```
Authorization: Bearer {token}
```

Rute za čitanje podataka (npr. lista projekata) su javno dostupne. Rute za kreiranje, izmenu i brisanje zahtevaju validan token i, u zavisnosti od rute, odgovarajuću ulogu korisnika.

---

## Pregled API ruta

| Metoda | Ruta | Opis | Zaštita |
|---|---|---|---|
| POST | `/api/register` | Registracija korisnika | javno |
| POST | `/api/login` | Prijava korisnika | javno |
| POST | `/api/logout` | Odjava korisnika | token |
| GET | `/api/projects` | Lista projekata (paginacija, filter, pretraga, sortiranje) | javno |
| POST | `/api/projects` | Kreiranje projekta | token + client/admin |
| GET | `/api/projects/{id}` | Detalji projekta | javno |
| PUT/PATCH | `/api/projects/{id}` | Izmena projekta | token + vlasnik |
| DELETE | `/api/projects/{id}` | Brisanje projekta | token + vlasnik |
| GET | `/api/projects/{id}/convert-budget` | Konverzija budžeta u valutu | javno |
| GET | `/api/projects/{id}/bids` | Ponude za projekat | javno |
| POST | `/api/projects/{id}/bids` | Slanje ponude | token + freelancer/admin |
| PATCH | `/api/bids/{id}/accept` | Prihvatanje ponude (transakciono) | token + client/admin |
| GET | `/api/skills` | Lista veština | javno |
| POST | `/api/skills` | Kreiranje veštine | token |
| GET | `/api/profiles` | Lista profila | javno |
| POST | `/api/profiles` | Kreiranje profila | token |
| PATCH | `/api/profiles` | Izmena sopstvenog profila | token |
| POST | `/api/profiles/skills` | Povezivanje veština sa profilom | token |
| POST | `/api/profiles/cv` | Upload CV fajla | token |
| GET | `/api/profiles/{id}/github-repos` | GitHub repozitorijumi freelancera | javno |

Kompletna specifikacija svake rute (headeri, parametri, format odgovora) nalazi se u pratećoj dokumentaciji seminarskog rada.

---

## Testiranje

Aplikacija je testirana kroz **Postman**. Kolekcija zahteva za sve rute prikazana je u dokumentaciji seminarskog rada (poglavlje 3 — Korisničko uputstvo).