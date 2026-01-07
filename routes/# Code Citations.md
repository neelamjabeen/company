# Code Citations

## License: unknown
https://github.com/84115/website/tree/f741c167ef32fcf1307f1400668b31edc1a4e6a9/source/_drafts/2021-04-26-product-variants-laravel.markdown

```
:

```php
public function up()
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description'
```


## License: unknown
https://github.com/mejison/tmdb-base/tree/3b47f01421564c0bd903fdbbd03eb270ae25b214/common/Database/migrations/2022_08_11_170041_create_products_table.php

```
)
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description')->nullable();
        $table
```


## License: unknown
https://github.com/AbdelazizHanzaz/products_barcode_api/tree/17ea806157f0b065411d70fc54b3e584b535055f/database/migrations/2023_07_19_123558_create_products_table.php

```
('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description')->nullable();
        $table->decimal('price
```


## License: unknown
https://github.com/chekhxv/portfolio/tree/e01b0bba63c41eedb1560d02b54283f4b0c5f47f/database/migrations/2023_06_24_234830_create_services_table.php

```
(Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description')->nullable();
        $table->decimal('price', 8, 2)
```


## License: unknown
https://github.com/69amirhossein69/99121022/tree/1462ca5525b9f90f1925620ecdfab2aabe53f4b5/final%20project/compare-products-app/database/migrations/2023_06_24_150206_create_products_table.php

```
table->string('name');
        $table->text('description')->nullable();
        $table->decimal('price', 8, 2);
        $table->string('image')->nullable(
```

