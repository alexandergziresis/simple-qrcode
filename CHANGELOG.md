Simple QrCode
=============

##Change Log

#### 5.2.0
**Improvements**
* `errorCorrection()` and `gradient()` now validate their value and throw an `InvalidArgumentException` with a clear message, instead of an internal BaconQrCode error.
* `merge()` throws an `InvalidArgumentException` when the file cannot be read, and accepts paths relative to the Laravel base path with or without a leading `/`.
* `Image` throws an `InvalidArgumentException` when the data is not a valid image, and uses `GdImage` instead of `resource`.
* `ImageMerge::merge()` rejects a percentage of 0 or less.
* Calling an unknown data type now throws a `BadMethodCallException` that names the method.
* The service provider registers `Generator::class`, which is what the facade resolves, and keeps `qrcode` as an alias.
* Typed properties and return types across the package.

**Possible impact**
* Code that extends `Generator`, `Image`, `ImageMerge` or the data types and redeclares their properties or protected methods may need matching types.
* `ImageMerge` no longer has the protected properties `sourceImageHeight`, `sourceImageWidth`, `mergeImageHeight`, `mergeImageWidth` and `mergeRatio`.

**Development**
* PHPStan (level 6) and Laravel Pint, run in CI. New composer scripts: `analyse`, `lint` and `format`.

#### 5.1.0
* PHP 8.2 or newer is now required. Projects on older PHP versions stay on 5.0.0, since Composer will not install this release there.
* `bacon/bacon-qr-code` ^3.0 is now required (v2 is no longer supported).
* Development: PHPUnit 11, and the test suite now fails on deprecations.

#### 5.0.0
**Breaking changes**
* The default margin is now 4 modules (the ISO/IEC 18004 quiet zone) instead of 0. With the same `size()`, the code is drawn smaller inside the image. Use `->margin(0)` to keep the previous output.
* When an image is merged with `merge()` / `mergeString()` and no `errorCorrection()` is set, error correction level H (30%) is used instead of L (7%), so the area covered by the logo can still be recovered when scanning.
* WiFi: `;`, `,`, `:`, `\` and `"` in the SSID and password are now escaped with `\`, and a boolean `hidden` value is written as `H:true` / `H:false` instead of `H:1`.
* Email: spaces in the subject and body are encoded as `%20` (RFC 3986) instead of `+`.
* SMS: the message is now URL-encoded.

**Fixes**
* Merged PNG images keep their alpha channel; transparent backgrounds no longer become opaque.
* Fixed the PHP 8.4 deprecation for an implicitly nullable parameter in `Generator::generate()`.

**Additions**
* New public method `Generator::getErrorCorrection()`, which returns the error correction level that will be used.

#### 2.0.0
* Fixed a bug where the merge image was not reset correctly. (#93)
* Added Laravel auto discovery support. (#82) - Thanks [mazedlx](https://github.com/mazedlx)

#### 1.5.1
* Fixed a bug where a QrCode used within a loop would not generate correctly.

#### 1.5.0
* Added Portuguese translation. -Thanks [francisek](https://github.com/francisek) and [Varpie!](https://github.com/Varpie)
* Added BitCoin helper

#### 1.4.6
* Added Portuguese translation. -Thanks [felipewmartins!](https://github.com/felipewmartins)

#### 1.4.5
* Added Spanish translation. -Thanks [gtarraga!](https://github.com/gtarraga)
* Added Hindi translation. -Thanks [himanshu81494!](https://github.com/himanshu81494)

#### 1.4.4
* Added Italian translation. -Thanks [simocosimo!](https://github.com/simocosimo)

#### 1.4.3
* Updated the docs to our new format.
* Correct some typos in the Russian translation.

#### 1.4.2
* Added Russian translation. -Thanks Victoria!
* Added Chinese translation. -Thanks [blusewang!](https://github.com/blusewang)

#### 1.4.1
* Improved the quality of QrCodes with logos merge on them.  -Thanks [tuupke!](https://github.com/tuupke)

#### 1.4.0
* Added the `mergeString` method.  This method adds the ability to pass in a binary string to create a QrCode with an image on it.  -Thanks [tuupke!](https://github.com/tuupke)

#### 1.3.3
* Allow absolute paths to be used with the `merge` method.

#### 1.3.2
* Changed `bindShared` to `singleton` to support Laravel 5.2  -Thanks [lhdev!](https://github.com/lhdev)

#### 1.3.1
* Fixed a bug where `merge` did not work as expected when used with `size.`

#### 1.3.0
* Added `merge` method.
* Fixed a typo in the readme.

#### 1.2.0
* Added full support for Laravel 5
* Added the following helpers.
  * E-Mail
  * Geo
  * Phone Number
  * SMS
  * WiFi

#### 1.1.1
* Update dependencies.
* Corrected some composer file issues.
* Added some missing Laravel information to the QrCode Service Provider.

####1.1.0
* Added the ability to change the character encoding.
