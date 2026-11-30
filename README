<div align="center">

# 🏋️ FitPulse

**Espace adhérent sécurisé par double authentification (TOTP)**

![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white)
![2FA](https://img.shields.io/badge/2FA-TOTP-d6336c)

TP BTS SIO2 B3 · Cybersécurité

</div>

---

## 📖 Présentation

FitPulse est le site d'une salle de sport fictive. Après le piratage du compte d'un adhérent, le gérant exige une **double authentification** avant l'accès à l'espace adhérent. Le site est réalisé en PHP et MySQL, sans framework.

## ✨ Fonctionnalités

- Inscription d'un adhérent (mot de passe haché avec `password_hash`)
- Connexion en deux étapes : mot de passe, puis code TOTP à 6 chiffres
- QR code généré en local (SVG), sans requête externe
- Codes de secours à usage unique, stockés hachés
- 5 essais maximum, puis retour à la page de connexion
- Espace adhérent protégé : planning et réservation de cours

## 🔐 Sécurité

| Mesure | Mise en œuvre |
|---|---|
| Mots de passe | `password_hash` / `password_verify` |
| Injections SQL | Requêtes préparées PDO |
| XSS | Sorties échappées avec `htmlspecialchars` |
| Fixation de session | `session_regenerate_id(true)` à la connexion |
| Seconde étape | Seul un identifiant en attente est gardé en session avant validation |
| Force brute | 5 essais maximum |
| Perte du téléphone | Codes de secours à usage unique |

## 🛠️ Installation

**Prérequis :** PHP 8.2+ (extensions `mbstring`, `iconv`, `pdo_mysql`), Composer, MySQL ou MariaDB (XAMPP convient), une application d'authentification (Google Authenticator, Microsoft Authenticator, Aegis).

```bash
git clone https://github.com/l-lienard/FitPulse.git
cd FitPulse
composer install
cp db.example.php db.php
```

1. Renseigner ses identifiants MySQL dans `db.php`.
2. Importer `schema.sql` (phpMyAdmin ou `mysql -u root -p < schema.sql`).
3. Lancer le site :
   - avec XAMPP : placer le dossier dans `htdocs` et ouvrir `http://localhost/FitPulse/inscription.php` ;
   - ou avec PHP : `php -S localhost:8000`, puis `http://localhost:8000/inscription.php`.

> ⏱️ Le code TOTP dépend de l'heure : l'horloge du serveur et celle du téléphone doivent être à l'heure.

## 🚀 Utilisation

1. Créer un compte sur `inscription.php`.
2. Se connecter, puis ouvrir `activer_2fa.php` (lien depuis l'espace adhérent).
3. Scanner le QR code, saisir le code affiché, noter les codes de secours.
4. Se déconnecter et se reconnecter : mot de passe, puis code à 6 chiffres.

## 📁 Structure

```
FitPulse/
├── config_2fa.php        configuration de la bibliothèque TOTP
├── db.example.php        modèle de connexion (copier en db.php)
├── schema.sql            base de données
├── inscription.php       création de compte
├── login.php             première étape
├── verifier_2fa.php      seconde étape
├── activer_2fa.php       activation du TOTP
├── espace_adherent.php   espace protégé
├── logout.php            déconnexion
└── style.css             mise en forme
```

## ⚠️ Limites

- Le secret TOTP est stocké en clair en base : il doit rester lisible par le serveur et ne peut pas être haché. En production, on le chiffrerait au repos, avec une clé conservée hors de la base.
- La perte du téléphone oblige à passer par les codes de secours.

## 📚 Bibliothèques

- [robthree/twofactorauth](https://github.com/RobThree/TwoFactorAuth)
- [bacon/bacon-qr-code](https://github.com/Bacon/BaconQrCode)
