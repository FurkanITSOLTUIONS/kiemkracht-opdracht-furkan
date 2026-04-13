# KiemKracht - Ticket Upload Applicatie

Deze applicatie is gebouwd met Laravel 11. Het stelt gebruikers in staat om via een formulier hun gegevens en een kassaticket (PNG, JPG, PDF) veilig te uploaden.

## Gemaakte keuzes & Beveiliging
- **Bestandsnamen:** Er wordt gebruik gemaakt van `Str::uuid()` om unieke bestandsnamen te genereren. Dit voorkomt overschrijvingen en schermt de originele bestandsnaam af.
- **Validatie:** Strenge backend validatie op extensies (`mimes:png,jpg,pdf`) en maximale bestandsgrootte (2MB).
- **Frontend:** Semantische HTML5 en Bootstrap 5 gebruikt voor een strak en responsief formulier.

## Installatie Instructies
Volg deze stappen om het project lokaal te draaien:

1. Clone de repository: `git clone https://github.com/FurkanITSOLTUIONS/kiemkracht-opdracht-furkan `
2. Installeer dependencies: `composer install`
3. Kopieer het environment bestand: `cp .env.example .env`
4. Genereer een app key: `php artisan key:generate`
5. Voer de database migraties uit (maakt een SQLite database aan): `php artisan migrate`
6. Start de lokale server: `php artisan serve`