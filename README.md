# malagasy-address-laravel

A Laravel validation rule for the codes of the regions, districts, communes and fokontany of
Madagascar, on top of [mdgascar/malagasy-address](https://github.com/mdgascar/malagasy-address-php).
Laravel 12 and 13, PHP 8.3+.

**Docs:** [mdgascar.github.io/malagasy-docs/docs/places](https://mdgascar.github.io/malagasy-docs/docs/places/).

```sh
composer require mdgascar/malagasy-address-laravel
```

The service provider registers itself.

```php
use Mdgascar\MalagasyAddress\Laravel\Rules\MalagasyPlace;
use Mdgascar\MalagasyAddress\Places\PlaceLevel;

$request->validate([
    'region'  => ['required', 'mg_place:region'],
    'commune' => ['required', new MalagasyPlace(PlaceLevel::Commune)],
    'place'   => ['required', 'mg_place'],
]);
```

`mg_place` accepts any level; add `:region`, `:district`, `:commune` or `:fokontany` to accept one.
The rule checks that the code exists in the list of divisions.

Messages come in English and French. Publish them with
`php artisan vendor:publish --tag=malagasy-address-lang` to change the wording.

## Data and licence

The code is MIT. The place data comes from the OCHA COD-AB for Madagascar (CC BY-IGO): see the
`NOTICE` of [malagasy-address-php](https://github.com/mdgascar/malagasy-address-php).

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md).

## License

[MIT](LICENSE)
