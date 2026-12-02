# Konferencijų valdymo sistema

Svečiai gali peržiūrėti konferencijų sąrašą ir atskirų renginių informaciją. Prisijungęs administratorius gali kurti, redaguoti ir šalinti konferencijas. Šalinant rodomas patvirtinimo dialogas.

## Paleidimas

Reikia PHP 8.2 ar naujesnės versijos su `pdo_sqlite`, `mbstring` ir `xml` plėtiniais, „Composer“, „Node.js“ 20.19+ arba 22.12+ ir NPM.

```sh
composer install
cp .env.example .env
php artisan key:generate
```

Faile `.env` nustatykite administratoriaus adresą `ADMIN_EMAIL` ir pasirinkite slaptažodį `ADMIN_PASSWORD`. „Windows PowerShell“ aplinkoje naudokite `Copy-Item .env.example .env`.

```sh
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate --seed
npm ci
npm run build
php artisan serve
```

Atverkite `http://127.0.0.1:8000`. Komanda `migrate --seed` sukuria vietinę „SQLite“ duomenų bazę, prideda pavyzdines konferencijas ir sukuria administratorių, kai užpildyti abu jo nustatymai. Pakartotinis paleidimas išsaugo esamo administratoriaus slaptažodį.

## Projekto struktūra

- `routes/web.php` aprašo maršrutus ir riboja administravimo prieigą su `auth` tarpine programine įranga.
- `ConferenceController` vykdo konferencijų operacijas. Kūrimo ir redagavimo duomenis tikrina `ConferenceRequest`, o abi formos naudoja `conferences/fields.blade.php`.
- `AuthController` valdo prisijungimą ir atsijungimą. Programoje sukurtos naudotojų paskyros skirtos administratoriams. Viešos registracijos forma nenumatyta.
- `lang/lt` saugo sąsajos, validavimo ir pavyzdinių duomenų tekstus.
- „Bootstrap“ CSS ir šalinimo dialogo „Bootstrap“ JavaScript diegiami per NPM ir kompiliuojami su „Vite“. Dienos žurnalai rašomi į `storage/logs`.

## Patikra

```sh
php artisan test
npm run build
```

Testai tikrina svečių prieigą, autentifikaciją, konferencijų kūrimą, redagavimą, šalinimą ir netinkamų duomenų atmetimą.

## Pateikimas

Projekto istorijoje yra pagrindinė šaka `main` ir projekto šaka `feature/conference-management`. ZIP archyve esantis `.git` katalogas išsaugo abi šakas ir visus pakeitimų įrašus. Į savo Git saugyklą įkelkite abi šakas ir pateikite jos nuorodą bei projekto ZIP archyvą „Moodle“.
