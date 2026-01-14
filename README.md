# mjamilasfihani/recruitment-rs-delta-surya

This is official repository of Mohammad Jamil Asfihani mini project for Recruitment IT at RS Delta Surya.

## Requirements

Kindly reminder, that this project is can be running on these requirement :

- Laravel 12.x
- PHP 8.3 | 8.4
- Node 20+ | 22+ | 22+

## Installing

There is two method of installing the project, neither clone or download buildable CSS/JS resources.

If you choose the 1st one, after cloning... execute `composer install` also `npm install` followed by `npm run build`.

If you choose the 2nd one, feel free to run `composer install` only.

## Configuration

Copy the `.env.example` into `.env` and run `php artisan key:generate`

Set the `RS_DELTA_SURYA_*` keys with yours.

Don't forget to set the DB connection also.

And that's all the basic configuration.

## Migration

Run the migration like usual, but for the DB seeder use `--seeder=UserSeeder`, it will dump for about 2 account.

As Doctor :

```text
    name     : Dokter
    email    : dokter@example.net
    password : password
```

As Pharmacist :

```text
    name     : Apoteker
    email    : apoteker@example.net
    password : password
```

## Extra Information

I was creating this project by using Laravel Herd, so you can later change the `APP_URL` & `SESSION_DOMAIN` based on what on your machine is.
