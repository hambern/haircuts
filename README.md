# Startmall med Flight PHP

Välkommen till kursen **Webbserverprogrammering 1**! Det här repositoryt är din officiella startmall för att bygga moderna, säkra och databasdrivna webbapplikationer i PHP.

Mallen är utformad för att ge dig en ren och professionell grund enligt **MVC-mönstret (Model - View - Controller)** utan onödigt "magiskt" krångel, så att du förstår exakt hur koden hänger ihop hela vägen från webbläsarens anrop till databasen och tillbaka.

---

## 📌 Vad är detta repository och vad är Flight PHP?

### Vad är detta repository?
Detta är ett förberett projekt ("boilerplate") anpassat för gymnasiekursen *Webbserverprogrammering 1*. Det innehåller:
- En färdig struktur för **MVC** (`controllers/`, `models/`, `views/`).
- Säker konfigurationshantering (`config.php` vs `config.sample.php`).
- Färdig routing och åtkomstskydd via `.htaccess` (utan att behöva en krånglig undermapp).
- Automatisk klassinläsning via **Composer** (PSR-4 autoloading).
- Enkel och säker koppling till MySQL-databaser via `PdoWrapper`.
- Instruktioner för AI-kodassistenter via [**`AGENTS.md`**](AGENTS.md).

### Vad är Flight PHP?
[Flight PHP](https://flightphp.com/) är ett **mikroramverk** för PHP. Till skillnad från stora, tunga ramverk (som Laravel eller Symfony) som döljer mycket av vad som sker bakom kulisserna, är Flight extremt lättviktigt, snabbt och minimalistiskt. 

Flight ger dig ett modernt sätt att hantera **routing** (vilken URL som leder till vilken kod) och **rendering av vyer** (HTML-mallar), samtidigt som du själv har full kontroll och insyn över koden. Det gör Flight till det perfekta verktyget för att lära sig grunderna i webbserverprogrammering!

## 📖 Innehållsförteckning
1. [Vad är detta repository och vad är Flight PHP?](#-vad-är-detta-repository-och-vad-är-flight-php)
2. [Kurskoppling: Webbserverprogrammering 1](#-kurskoppling-webbserverprogrammering-1-100-poäng)
3. [Betygskriterier och hur du når dem](#-betygskriterier-och-hur-du-når-dem)
4. [Teoretisk & Teknisk Genomgång](#-teoretisk--teknisk-genomgång)
   - [1. Hur webben fungerar (Front Controller)](#1-hur-webben-fungerar-klient-server--front-controller)
   - [2. Webbservern och `.htaccess`](#2-webbservern-och-htaccess)
   - [3. Pakethanteraren Composer & Autoloading](#3-pakethanteraren-composer--autoloading-psr-4)
   - [4. Klasser och OOP](#4-klasser-och-objektorienterad-programmering-oop)
   - [5. Namnrymder (`namespace` & `use`)](#5-namnrymder-namespace--use)
   - [6. Arkitekturmönstret MVC](#6-arkitekturmönstret-mvc-model---view---controller)
   - [7. Datalagring & MySQL](#7-datalagring--mysql)
   - [8. Teckenkodning (UTF-8)](#8-teckenkodning-utf-8)
   - [9. Webbsäkerhet: Hot & Motåtgärder](#9-webbsäkerhet-hot--motåtgärder)
   - [10. Formulär & HTTP-metoder (GET vs POST)](#10-formulär--http-metoder-get-vs-post)
   - [11. Felsökning & Kvalitetssäkring](#11-felsökning--kvalitetssäkring)
5. [Snabbstart: Kom igång steg för steg](#-snabbstart-kom-igång-steg-för-steg)
6. [Egna sidoprojekt & AI-assistenter (AGENTS.md)](#-egna-sidoprojekt--ai-assistenter-agentsmd)
7. [Hur du visar dina kunskaper på de olika betygsnivåerna](#-hur-du-visar-dina-kunskaper-på-de-olika-betygsnivåerna)

---

## 🎯 Kurskoppling: Webbserverprogrammering 1 (100 poäng)

Detta repository och arbetet i kursen är direkt kopplat till Skolverkets kursplan (**WESWEB01**).

### Centralt innehåll som behandlas i denna mall:
| Område i kursplanen | Hur det tillämpas i projektet |
| :--- | :--- |
| **Webbserverns funktionalitet & protokoll** | HTTP-förfrågningar (Request/Response), Apache, `.htaccess` och Front Controller-mönstret. |
| **Applikationsarkitektur & logikseparation** | **MVC-mönstret**: Databas/affärslogik i `models/`, flödesstyrning i `controllers/`, HTML-presentation i `views/`. |
| **Datalagring i relationsdatabas** | MySQL-anslutning via PDO, SQL-frågor (CRUD), tabellrelationer och datapersistens. |
| **Teckenkodning** | Konsekvent användning av `UTF-8` och `utf8mb4` i PHP, HTML och MySQL för att hantera å, ä, ö och emojis korrekt. |
| **Grundläggande säkerhet & sårbarheter** | Skydd mot **XSS** via `htmlspecialchars()`, skydd mot **SQL Injection** via *prepared statements*, samt hemlighållande av lösenord via `.gitignore`. |
| **Kodning & dokumentation enligt praxis** | Objektorienterad PHP (OOP), PSR-4 standard för namnrymder, ren kodstruktur samt Git-versionshantering. |
| **Kvalitetssäkring & testning** | Testning av endpoints, manuella testprotokoll och systematisk felsökning. |

---

## 🏆 Betygskriterier och hur du når dem

| Betygsnivå | Vad som krävs i koden och projektet |
| :--- | :--- |
| **Betyg E** | • Du förstår översiktligt hur server och klient samspelar.<br>• Du bygger en enkel applikation där HTML (vyer) i begränsad utsträckning är skild från PHP-koden.<br>• Du implementerar enkel datalagring mellan sidvisningar (läsa/skriva till databas eller sessions).<br>• Du identifierar grundläggande hot (t.ex. XSS/SQLi) och vidtar enkla åtgärder.<br>• Koden är läsbar och översiktligt kommenterad. |
| **Betyg C** | • Du beskriver utförligt arkitekturen och tekniken bakom dynamiska webbplatser.<br>• Presentationslogiken är **helt skild** från applikationens övriga logik (tydlig MVC-struktur).<br>• Du följer given kodningsstandard och har en genomarbetad databaslösning med permanent lagring.<br>• Du kontrollerar och kvalitetssäkrar applikationen med hjälp av **strukturerade tester**.<br>• Du identifierar sårbarheter och vidtar åtgärder för att skydda applikationen. |
| **Betyg A** | • Du beskriver utförligt och nyanserat arkitektur, mjukvarugränssnitt och webbprotokoll.<br>• Applikationen driver en **komplett databasdriven webbplats** med flera tabeller, relationer och komplex funktionalitet (t.ex. inloggning, behörigheter, CRUD).<br>• Koden följer strikt kodningsstandard (OOP, DRY, PSR), är utförligt kommenterad och robust felhanterad.<br>• Du verifierar funktionalitet och säkerhet med **flera omfattande tester (både manuella och systematiska)**.<br>• Du identifierar **flera avancerade sårbarheter** (CSRF, sessionsstölder, SQLi, XSS) och tillämpar effektiva motåtgärder. |

---

## 📚 Teoretisk & Teknisk Genomgång

### 1. Hur webben fungerar (Klient, Server & Front Controller)
När en användare besöker en webbadress skickar webbläsaren (klienten) en **HTTP Request** till webbservern. Servern kör PHP-koden och skickar tillbaka ett **HTTP Response** bestående av ren HTML, CSS och JS.

I stället för att ha separata `.php`-filer för varje undersida (som `kontakt.php`, `produkter.php`) använder vi **Front Controller-mönstret**:
1. Alla anrop styrs via webbservern (`.htaccess`) till en gemensam startpunkt: **`index.php`**.
2. I `index.php` finns en **Router** som läser av vilken sökväg som anropades och skickar vidare uppdraget till rätt **Controller**.

```text
Webbläsare (t.ex. GET /produkter)
        │
        ▼
   .htaccess (Omdirigerar allt till index.php)
        │
        ▼
    index.php (Router: "Vem ska hantera /produkter?")
        │
        ▼
 ProductController::index() (Hämtar data och renderar sidan)
```

---

### 2. Webbservern och `.htaccess`
Filen [`.htaccess`](.htaccess) styr hur Apache-webbservern hanterar förfrågningar i mappen:
- **URL Rewrite:** Gör snygga webbadresser möjliga (t.ex. `mittprojekt/produkter` istället för `mittprojekt/index.php?page=produkter`).
- **Säkerhetsblockering:** Eftersom vi inte har en separat `public`-mapp, förbjuder `.htaccess` direkt webbläsaråtkomst till känsliga filer och mappar (`config.php`, `controllers/`, `models/`, `vendor/`, `composer.json`, `.git`).

---

### 3. Pakethanteraren Composer & Autoloading (PSR-4)
**Composer** är PHP:s officiella pakethanterare.
- **`composer.json`**: Beskriver vilka externa bibliotek projektet använder (t.ex. `mikecao/flight`) samt var våra egna klasser finns.
- **`vendor/`**: Mappen där alla externa paket hamnar. Denna mapp versionshanteras **inte** i Git.
- **PSR-4 Autoloading:** Gör att vi slipper skriva `require` för varje klassfil! När du anropar `App\Controllers\HomeController` letar Composer automatiskt upp filen `controllers/HomeController.php`.

```bash
# Installera paket vid nytt projekt
composer install

# Uppdatera klasskartan om du lagt till nya namespaces
composer dump-autoload
```

---

### 4. Klasser och Objektorienterad Programmering (OOP)
All logik i projektet organiseras i **klasser**.
- En **klass** är en mall eller ritning som samlar relaterade funktioner (**metoder**) och variabler (**egenskaper**).
- **Statiska metoder (`public static function`):** Metoder som anropas direkt på klassen utan att man först måste skapa ett objekt med `new`:
  ```php
  // Anrop med :: (Scope Resolution Operator)
  HomeController::index();
  Product::all();
  ```
- **Klassnamn som sträng (`::class`):** `HomeController::class` ger strängen `"App\Controllers\HomeController"`. Detta ger dig kodkomplettering och stavningskontroll i editorn.

---

### 5. Namnrymder (`namespace` & `use`)
Namnrymder fungerar som virtuella mappar för att förhindra krockar mellan klasser med samma namn:
```php
// I controllers/HomeController.php
namespace App\Controllers;

// Importera klasser från andra namnrymder
use Flight;
use App\Models\Product;

class HomeController {
    // ...
}
```

---

### 6. Arkitekturmönstret MVC (Model - View - Controller)
MVC är industristandard för att hålla koden ren, strukturerad och testbar:

```text
               ┌───────────────┐
               │    Browser    │
               └───────┬───────┘
                       │ 1. Anrop (/produkter)
                       ▼
               ┌───────────────┐
               │   index.php   │
               │   (Router)    │
               └───────┬───────┘
                       │ 2. Anropar Controller
                       ▼
               ┌───────────────┐
         ┌────►│  Controller   ├────┐
         │     └───────────────┘    │
3. Hämtar│                          │ 4. Skickar data
   data  │                          │    till vyn
         ▼                          ▼
  ┌──────────────┐          ┌──────────────┐
  │    Model     │          │     View     │
  │ (SQL/Data)   │          │ (HTML/Layout)│
  └──────────────┘          └──────────────┘
```

1. **Model (`models/`):**
   - Ansvarar för **data** och **affärslogik**.
   - Pratar med databasen (SQL-frågor, spara, hämta, uppdatera).
   - Innehåller **ingen HTML**.
2. **View (`views/`):**
   - Ansvarar för **användargränssnittet (HTML/CSS)**.
   - Tar emot variabler från controllern och skriver ut dem.
   - Kör **inga SQL-frågor**.
3. **Controller (`controllers/`):**
   - Applikationens samordnare ("spindeln i nätet").
   - Tar emot anropet från routern, ber modellen om data, och skickar datan till vyn.

---

### 7. Datalagring & MySQL
Vi använder PHP:s **PDO (PHP Data Objects)** via Flights inbyggda verktyg `PdoWrapper` (`Flight::db()`).

```php
// Hämta flera rader som array
$users = Flight::db()->fetchAll("SELECT * FROM users");

// Hämta en enskild rad
$user = Flight::db()->fetchRow("SELECT * FROM users WHERE id = ?", [$id]);

// Hämta ett enskilt fält/värde
$count = Flight::db()->fetchField("SELECT COUNT(*) FROM users");

// Köra INSERT, UPDATE eller DELETE
Flight::db()->runQuery("INSERT INTO users (username, email) VALUES (?, ?)", [$username, $email]);
```

---

### 8. Teckenkodning (UTF-8)
För att svenska tecken (å, ä, ö) och emojis ska fungera överallt måste alla delar av systemet tala samma teckenkodning:
1. **HTML:** `<meta charset="UTF-8">` i `layout.php`.
2. **PHP:** `mb_internal_encoding('UTF-8');`
3. **MySQL:** Anslutningen körs med `charset=utf8mb4` i `config.php`.

---

### 9. Webbsäkerhet: Hot & Motåtgärder

#### 1. XSS (Cross-Site Scripting)
Uppstår när opålitlig användardata skrivs ut direkt i HTML utan att specialtecken escapas.
- **Hot:** En angripare matar in `<script>stjälKakor()</script>` som körs i andra användares webbläsare.
- **Åtgärd:** Använd **alltid** `htmlspecialchars()` vid utskrift i vyer:
  ```php
  <!-- SÄKERT -->
  <h2>Välkommen <?= htmlspecialchars($name) ?></h2>
  ```

#### 2. SQL Injection
Uppstår när man sätter ihop SQL-frågor genom att klistra ihop textsträngar.
- **Hot:** En angripare kan skriva `' OR '1'='1` och komma åt all data eller tömma databasen.
- **Åtgärd:** Använd **alltid parametraterade frågor (Prepared Statements)** med frågetecken `?`:
  ```php
  // SÄKERT: Parametrarna skickas separat till MySQL
  Flight::db()->fetchRow("SELECT * FROM users WHERE username = ?", [$userInput]);

  // LIVSFARLIGT: Gör ALDRIG så här!
  Flight::db()->fetchRow("SELECT * FROM users WHERE username = '" . $userInput . "'");
  ```

#### 3. Känslig information i Git
- **Hot:** Du råkar ladda upp dina databaslösenord till ett publikt GitHub-repo.
- **Åtgärd:** Lösenord sparas i `config.php`, som listas i [`.gitignore`](.gitignore). Mallen delas istället via `config.sample.php`.

---

### 10. Formulär & HTTP-metoder (GET vs POST)
- **`GET`:** Används för att **hämta** data (t.ex. visa en sida eller söka). Parametrar syns i URL:en (`/produkter?sort=pris`).
- **`POST`:** Används för att **skicka in/spara** data (t.ex. registrera konto, logga in, spara kommentar). Datan skickas i anropets "kropp" (body) och syns inte i URL:en.

```php
// Rutt i index.php
Flight::route('POST /kontakt', [ContactController::class, 'submit']);

// I ContactController.php
public static function submit() {
    $name  = Flight::request()->data->name;
    $email = Flight::request()->data->email;

    // 1. Validera indata
    if (empty($name) || empty($email)) {
        die("Alla fält måste fyllas i.");
    }

    // 2. Spara i modell
    Message::create($name, $email);

    // 3. Omdirigera (Post/Redirect/Get-mönstret)
    Flight::redirect('/tack');
}
```

---

### 11. Felsökning & Kvalitetssäkring

#### Vanliga HTTP-statuskoder:
- **`200 OK`**: Allt fungerade.
- **`302 Found`**: Omdirigering (`Flight::redirect()`).
- **`404 Not Found`**: Rutten finns inte definierad i `index.php` eller så är URL:en felstavad.
- **`500 Internal Server Error`**: Syntaxfel, fel i SQL-fråga eller PHP-krasch.

#### Felsökningstips:
1. **Visa felmeddelanden under utveckling:**
   Lägg till detta överst i `index.php`:
   ```php
   ini_set('display_errors', 1);
   error_reporting(E_ALL);
   ```
2. **Inspektera variabler:**
   ```php
   var_dump($minVariabel);
   die(); // Avbryter skriptet direkt här så att du kan läsa utskriften
   ```

---

## 🚀 Snabbstart: Kom igång steg för steg

Eftersom detta repository är en **GitHub Template** skapar du ditt eget projekt med några enkla klick:

1. **Skapa ditt eget repository från mallen:**
   - Gå till [github.com/hambern/boilerplate-flight](https://github.com/hambern/boilerplate-flight).
   - Klicka på den gröna knappen **"Use this template"** uppe till höger och välj **"Create a new repository"**.
   - Döp ditt nya repo till vad ditt projekt ska heta (t.ex. `mitt_projekt`).
   - Klicka på **"Create repository"**.

2. **Klona DITT nya repo till webbservern:**
   ```bash
   git clone git@github.com:ditt_användarnamn/mitt_projekt.git
   cd mitt_projekt
   ```
   *(Ersätt `ditt_användarnamn` med ditt eget GitHub-användarnamn).*

3. **Installera beroenden:**
   ```bash
   composer install
   ```

4. **Skapa din lokala konfigurationsfil:**
   ```bash
   cp config.sample.php config.php
   ```
   Öppna `config.php` och fyll i dina MySQL-uppgifter (`host`, `name`, `user`, `pass`).

5. **Öppna i webbläsaren:**
   Gå till din webbadress (t.ex. `http://localhost/mitt_projekt/` eller `https://student.oedu.se/~ditt_login/mitt_projekt/`). Startsidan ska nu visas!

---

## 🤖 Egna sidoprojekt & AI-assistenter (`AGENTS.md`)

Ett av de roligaste och mest lärorika sätten att utvecklas som programmerare är att **bygga egna sidoprojekt** (t.ex. en portfolio, ett spel, en träningslogg eller en app för din hobby) vid sidan av kursens obligatoriska uppgifter.

I dina egna sidoprojekt är det fritt fram att experimentera med moderna **AI-agenter och kodassistenter** (som t.ex. Antigravity, Cursor, GitHub Copilot och Claude Code). 

I detta repo finns filen [**`AGENTS.md`**](AGENTS.md). Den fungerar som en regelbok för AI:n så att den förstår projektets arkitektur, håller sig till Flight PHP och ren MVC, samt genererar säker och välstrukturerad kod!

> **⚠️ Tänk på:** Vid kursens obligatoriska inlämningar är det dina egna kunskaper som bedöms. Använd gärna AI som en pedagogisk tutor/stöttning för att förstå koncept, men se till att du själv behärskar och kan förklara koden du lämnar in.

---

## 📋 Hur du visar dina kunskaper på de olika betygsnivåerna

Här är konkreta exempel på vad du kan implementera, demonstrera och dokumentera i ditt projekt för att visa kunskaper som motsvarar betygskriterierna i **Webbserverprogrammering 1**.

---

### 🟢 Exempel på kunskapsbevis för Betyg E (Godkänd nivå)

För betyget E ska du visa att du förstår grunderna i hur en dynamisk webbserver fungerar och kan bygga en enkel, fungerande produkt:

- **Applikationsarkitektur & Separation:**
  - Du utvecklar en fungerande webbapplikation där HTML (vyer) i begränsad utsträckning är skild från applikationens övriga logik (t.ex. genom att använda grundlayouten i `views/` och styra sidvisningen via `controllers/`).
- **Datalagring & Persistens:**
  - Applikationen tillhandahåller en enkel lösning för **datapersistens mellan sidvisningar** (t.ex. att läsa data ur en databastabell, eller spara information i en enkel tabell eller session).
- **Kodkvalitet & Läsbarhet:**
  - Koden är läsbar, har en begriplig struktur och är översiktligt kommenterad så att man förstår vad olika funktioner gör.
- **Säkerhet & Hot:**
  - Du kan identifiera ett fåtal grundläggande sårbarheter och vidta enkla skyddsåtgärder (t.ex. att använda `htmlspecialchars()` mot XSS vid textutskrift och undvika att skriva lösenord öppet i källkoden).
- **Projekt & Dokumentation:**
  - Du gör en enkel projektplan för din applikation och genomför en enkel dokumentation och utvärdering av ditt färdiga arbete med enkel terminologi.

---

### 🟡 Exempel på kunskapsbevis för Betyg C (Bra nivå)

För betyget C visar du en tydligare förståelse för struktur, god kodstandard och säkerhet i webbservermiljön:

- **Applikationsarkitektur & Separation:**
  - Presentationslogiken är **helt och konsekvent skild** från applikations- och databaslogiken (en genomarbetad MVC-struktur där vyer endast innehåller HTML/utskrift, modeller sköter SQL/data och controllers styr flödet).
- **Datalagring & Databas:**
  - Applikationen har en genomtänkt lösning för **permanent datalagring** i en relationsdatabas (t.ex. att både kunna skapa, läsa och uppdatera data via SQL).
- **Kodstandard & Kvalitet:**
  - Koden följer en given kodningsstandard (t.ex. PSR-standard för namnrymder, klasser och metoder, konsekvent namngivning på variabler) och är översiktligt kommenterad.
- **Kvalitetssäkring & Testning:**
  - Du kontrollerar och kvalitetssäkrar applikationens funktion och säkerhet med hjälp av **några strukturerade tester** (t.ex. en dokumenterad testplan med manuella testfall för formulärinmatning, ogiltig data eller saknade parametrar).
- **Säkerhet:**
  - Du identifierar relevanta sårbarheter (t.ex. SQL Injections och bristande indatavalidering) och vidtar effektiva åtgärder (t.ex. prepared statements `?` och servervalidering av formulärfält).
- **Dokumentation & Begrepp:**
  - Du dokumenterar applikationens funktion och arkitektur noggrant, utvärderar resultatet med nyanserade omdömen och använder teknisk terminologi med viss säkerhet.

---

### 🔴 Exempel på kunskapsbevis för Betyg A (Mycket väl godkänd nivå)

För betyget A bygger du en mer komplex, robust och heltäckande produkt, och kan reflektera djupgående över teknikval, säkerhet och arkitektur:

- **Applikationsarkitektur & Mjukvarugränssnitt:**
  - Applikationen driver en **komplett, hel databasdriven webbplats** med hög modularitet, genomtänkta mjukvarugränssnitt (t.ex. väldefinierade modell- och controllermetoder eller JSON-endpoints/REST-liknande API-rutter) och ren MVC-separation.
- **Datalagring med viss komplexitet:**
  - Du hanterar permanent datalagring med **viss komplexitet** i MySQL (t.ex. full CRUD – Create, Read, Update, Delete, flera relaterade tabeller med Foreign Keys och `JOIN`-frågor).
  - Du hanterar tillstånd och behörigheter (t.ex. användarautentisering med sessioner och säkert hashadade lösenord via `password_hash()`).
- **Kodstandard & Robusthet:**
  - Koden följer strikt etablerad praxis och kodningsstandard, är utförligt och pedagogiskt kommenterad, samt har robust felhantering och sanering av all inkommande data.
- **Kvalitetssäkring & Flera tester:**
  - Du verifierar funktionalitet, gränsfall och säkerhet med hjälp av **flera omfattande tester (både manuella och systematiska)** och dokumenterar utfallet i ett strukturerat testprotokoll.
- **Avancerade säkerhetsåtgärder:**
  - Du identifierar **flera sårbarheter och hot** (t.ex. SQL-injection, XSS, CSRF, sessionskapning eller otillåten åtkomst till skyddade sidor) och implementerar avancerade och effektiva motåtgärder (t.ex. CSRF-tokens, behörighetskontroller i middleware/controllers och säker sessionshantering).
- **Projekt, Utvärdering & Förbättringsförslag:**
  - Du gör en utförlig och nyanserad dokumentation av arkitektur och säkerhet, utvärderar ditt arbete med djupgående reflektion, ger konkreta förslag på hur produkten kan förbättras, och har vid behov självständigt reviderat projektplanen under resans gång.
