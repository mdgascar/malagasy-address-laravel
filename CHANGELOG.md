# Changelog

`mdgascar/malagasy-address-laravel` follows the version of the `mdgascar/malagasy-address` it
requires. Merging `dev` into `main` tags the version in the first heading below and creates the
GitHub release; Packagist picks up the tag.

## 0.1.0

The `mg_place` rule (and the `MalagasyPlace` rule object) for the code of a region, district,
commune or fokontany, with English and French messages, with a level (`mg_place:commune`) and a
place to be inside (`mg_place:commune,MG11102`). The `@mgPlace` Blade directive prints a place with
its parents. The `AsPlace` cast stores a place as its code. Requires `mdgascar/malagasy-address ^0.1`.
