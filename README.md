# Validar cédula, RUC, celular, teléfono y placas de Ecuador en PHP

[![Latest Version on Packagist](https://img.shields.io/packagist/v/insoutt/ec-validator.svg?style=flat-square)](https://packagist.org/packages/insoutt/ec-validator)
[![Tests](https://img.shields.io/github/actions/workflow/status/insoutt/ec-validator/run-tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/insoutt/ec-validator/actions/workflows/run-tests.yml)
[![Total Downloads](https://img.shields.io/packagist/dt/insoutt/ec-validator.svg?style=flat-square)](https://packagist.org/packages/insoutt/ec-validator)

Paquete de PHP para validar la **cédula ecuatoriana** (código de provincia y dígito verificador), la estructura del **RUC**, números de **celular** y de **teléfono convencional**, y **placas** de autos, motos, diplomáticas, de internación temporal y de las Fuerzas Armadas. Compatible con PHP 7.4 u 8.1+ y sin dependencias en producción.

Con `insoutt/ec-validator` podrás realizar validaciones de distintos datos que se suele usar frecuentemente en Ecuador, como por ejemplo:

- Validar RUC
- Validar cédula
- Validar número de teléfono fijo
- Validar número de celular
- Validar placa de carro
- Validar placa de moto
- Validar placa diplomática, de internación temporal y de las Fuerzas Armadas

Si crees que falta validar alguna información adicional puedes crear una sugerencia en el [Foro de Discusiones](https://github.com/insoutt/ec-validator/discussions/new?category=ideas) para desarrollarla o también puedes crear un [Pull Request](https://github.com/insoutt/ec-validator/pulls) para ser implementado.

## Instalación

Para instalar el paquete debes ejecutar el siguiente comando en la terminal de tu proyecto:

```bash
composer require insoutt/ec-validator
```

## Uso

```php
require 'vendor/autoload.php';

use Insoutt\EcValidator\EcValidator;

// Crear Validador
$validator = new EcValidator(); // or EcValidator::make();
```

### Validar cédula ecuatoriana
```php
if ($validator->validateCedula('1710034065')) {
    echo "Cédula válida";
} else {
    echo "Cédula no válida: " . $validator->getError();
}

```

### Validar RUC de Ecuador
El número de RUC no tiene un algoritmo específico definido por lo que no existe un método exacto para validarlo. Ante esto la validación que se realiza es de estructura validando el código de provincia y el número de establecimiento.

Si conoces algún mejor método puedes publicarlo en el [Foro de Discusiones](https://github.com/insoutt/ec-validator/discussions/new?category=q-a) o [crear un Pull Request](https://github.com/insoutt/ec-validator/pulls) para implementarlo.

En el caso de validaciones de un RUC personal si se podría realizar ya que la comprobación sería la misma que la cédula más el código de establecimiento que por lo general es `001`.

```php
if ($validator->validateRuc('1790012356001')) {
    echo "RUC válido";
} else {
    echo "Ruc no válido: " . $validator->getError();
}
```

### Validar placa de vehículo en Ecuador
Se puede realizar validaciones especificas por placa de moto, placa de carro, placa diplomática, placa de internación temporal, placa de las Fuerzas Armadas o también se puede realizar una validación más general para validar cualquiera de estos casos.

Escribe la placa en mayúsculas y sin guion: solo se aceptan letras y números ASCII.

```php
// Validar cualquier tipo de placa (auto, moto, diplomática, internación temporal o Fuerzas Armadas)
if ($validator->validatePlaca('ABC1234') || $validator->validatePlaca('IX000A')) {
    echo "Placa válida";
} else {
    echo "Placa no válida: " . $validator->getError();
}

// Validar placa de auto
if ($validator->validatePlaca('ABC1234', EcValidator::VALIDATE_PLACA_CAR)) {
    echo "Placa de auto válida";
} else {
    echo "Placa de auto no válida: " . $validator->getError();
}

// Validar placa de moto
if ($validator->validatePlaca('IX617C', EcValidator::VALIDATE_PLACA_MOTO)) {
    echo "Placa de moto válida";
} else {
    echo "Placa de moto no válida: " . $validator->getError();
}

// Validar placa diplomática: CC, CD, OI o AT seguido de 4 dígitos
if ($validator->validatePlaca('CD0012', EcValidator::VALIDATE_PLACA_DIPLOMATIC)) {
    echo "Placa diplomática válida";
} else {
    echo "Placa diplomática no válida: " . $validator->getError();
}

// Validar placa de internación temporal: IT seguido de 4 dígitos
if ($validator->validatePlaca('IT0654', EcValidator::VALIDATE_PLACA_TEMPORARY)) {
    echo "Placa de internación temporal válida";
} else {
    echo "Placa de internación temporal no válida: " . $validator->getError();
}

// Validar placa de las Fuerzas Armadas: FT + letra, FN + letra o FAE, seguido de 4 dígitos
if ($validator->validatePlaca('FTA1234', EcValidator::VALIDATE_PLACA_ARMED_FORCES)) {
    echo "Placa de las Fuerzas Armadas válida";
} else {
    echo "Placa de las Fuerzas Armadas no válida: " . $validator->getError();
}
```

### Validar número de celular de Ecuador
Para validar un número de celular existen 3 escenarios:
- `EcValidator::VALIDATE_NATIONAL`: Número de celular nacional que empieza con `09`, para llamadas/mensajes dentro de Ecuador
- `EcValidator::VALIDATE_INTERNATIONAL`: Número de celular con el código de país `593`, para llamadas internacionales.
- `EcValidator::VALIDATE_GENERAL`: Validar ambos casos
```php
// Validar número de celular con prefijo 09 o con prefijo internacional 593
if ($validator->validateCellphone('0991234567') || $validator->validateCellphone('593991234567')) {
    echo "Número de celular válido";
} else {
    echo "Número de celular no válido: " . $validator->getError();
}

// Validar número de celular (nacional)
if ($validator->validateCellphone('0991234567', EcValidator::VALIDATE_NATIONAL)) {
    echo "Número de celular válido";
} else {
    echo "Número de celular no válido: " . $validator->getError();
}

// Validar número de celular (internacional)
if ($validator->validateCellphone('593991234567', EcValidator::VALIDATE_INTERNATIONAL)) {
    echo "Número de celular válido";
} else {
    echo "Número de celular no válido: " . $validator->getError();
}
```

### Validar teléfono convencional de Ecuador
Para los números de teléfono convencionales existen 4 tipos de validaciones:
- `EcValidator::VALIDATE_LOCAL`: Número de teléfono local para llamadas que son en la misma ciudad/provincia.
- `EcValidator::VALIDATE_NATIONAL`: Número de teléfono con el código de la provincia para llamadas entre distintas ciudades/provincias.
- `EcValidator::VALIDATE_INTERNATIONAL`: Número de teléfono con el código de país y provincia para llamadas internacionales.
- `EcValidator::VALIDATE_GENERAL`: Validar cualquiera de los 3 casos.

```php
// Validar teléfono local (sin código de provincia)
if ($validator->validateTelephone('2334590', EcValidator::VALIDATE_LOCAL)) {
    echo "Número de teléfono válido";
} else {
    echo "Número de teléfono no válido: " . $validator->getError();
}

// Validar teléfono (con código de provincia)
if ($validator->validateTelephone('072334590', EcValidator::VALIDATE_NATIONAL)) {
    echo "Número de teléfono válido";
} else {
    echo "Número de teléfono no válido: " . $validator->getError();
}

// Validar teléfono (con código de internacional)
if ($validator->validateTelephone('59322345678', EcValidator::VALIDATE_INTERNATIONAL)) {
    echo "Número de teléfono válido";
} else {
    echo "Número de teléfono no válido: " . $validator->getError();
}

// Validar teléfono local, con código de provincia o en formato internacional
if ($validator->validateTelephone('2345678') || $validator->validateTelephone('022345678') || $validator->validateTelephone('59322345678')) {
    echo "Número de teléfono válido";
} else {
    echo "Número de teléfono no válido: " . $validator->getError();
}
```

## API
A continuación se detalla los parámetros disponibles de cada método:

### `validateCedula($value)`

| Método                | Argumentos          | Descripción                                | Retorno                                   |
|-----------------------|---------------------|--------------------------------------------|-------------------------------------------|
| `validateCedula`       | `$value` (string)   | Valida un número de cédula ecuatoriana.    | `true` si es válido, `false` si no es válido. |

---

### `validateRuc($value)`

| Método                | Argumentos          | Descripción                                | Retorno                                   |
|-----------------------|---------------------|--------------------------------------------|-------------------------------------------|
| `validateRuc`          | `$value` (string)   | Valida un número de RUC ecuatoriano.       | `true` si es válido, `false` si no es válido. |

---

### `validatePlaca($value, $type = self::VALIDATE_GENERAL)`

| Método                | Argumentos                                              | Descripción                                                                                  | Retorno                                   |
|-----------------------|---------------------------------------------------------|----------------------------------------------------------------------------------------------|-------------------------------------------|
| `validatePlaca`        | `$value` (string), `$type` (string)                    | Valida una placa de vehículo. Tipos: `VALIDATE_PLACA_CAR`, `VALIDATE_PLACA_MOTO`, `VALIDATE_PLACA_DIPLOMATIC`, `VALIDATE_PLACA_TEMPORARY`, `VALIDATE_PLACA_ARMED_FORCES`, `VALIDATE_GENERAL`. | `true` si es válido, `false` si no es válido. |
---

### `validateCellphone($value, $type = self::VALIDATE_GENERAL)`

| Método                | Argumentos                                              | Descripción                                                                                     | Retorno                                   |
|-----------------------|---------------------------------------------------------|-------------------------------------------------------------------------------------------------|-------------------------------------------|
| `validateCellphone`    | `$value` (string), `$type` (string)                    | Valida un número de celular. Tipos: `VALIDATE_GENERAL`, `VALIDATE_NATIONAL`, `VALIDATE_INTERNATIONAL`. | `true` si es válido, `false` si no es válido. |

---

### `validateTelephone($value, $type = self::VALIDATE_GENERAL)`

| Método                | Argumentos                                              | Descripción                                                                                          | Retorno                                   |
|-----------------------|---------------------------------------------------------|------------------------------------------------------------------------------------------------------|-------------------------------------------|
| `validateTelephone`    | `$value` (string), `$type` (string)                    | Valida un número de teléfono fijo. Tipos: `VALIDATE_LOCAL`, `VALIDATE_NATIONAL`, `VALIDATE_INTERNATIONAL`, `VALIDATE_GENERAL`. | `true` si es válido, `false` si no es válido. |

---

### `getError()`

| Método                | Argumentos  | Descripción                                | Retorno                                   |
|-----------------------|-------------|--------------------------------------------|-------------------------------------------|
| `getError`            | Ninguno     | Devuelve el último mensaje de error registrado después de una validación fallida. | Mensaje de error o cadena vacía si no hay errores. |


## Preguntas frecuentes

### ¿Cómo se valida una cédula ecuatoriana?

`validateCedula()` comprueba, en este orden:

1. El valor es un `string` (un `int` devuelve `false`: usa siempre `string` para no perder los ceros iniciales).
2. Tiene exactamente 10 caracteres.
3. Solo contiene dígitos.
4. Los dos primeros dígitos son un código de provincia válido: del `01` al `24`, o `30` (extranjeros).
5. El último dígito es el verificador (módulo 10): los 9 primeros dígitos se multiplican alternadamente por 2 y por 1; a cada producto mayor que 9 se le resta 9; se suman los resultados y el verificador es lo que falta para llegar a la siguiente decena (`0` si la suma ya es múltiplo de 10).

Por ejemplo, para `1710034065` (provincia `17`, verificador `5`):

| Dígito                | 1 | 7 | 1 | 0 | 0 | 3 | 4 | 0 | 6 |
| --------------------- | - | - | - | - | - | - | - | - | - |
| Coeficiente           | 2 | 1 | 2 | 1 | 2 | 1 | 2 | 1 | 2 |
| Producto (si > 9, -9) | 2 | 7 | 2 | 0 | 0 | 3 | 8 | 0 | 3 |

La suma es 25, la siguiente decena es 30 y el verificador esperado es `30 - 25 = 5`, que coincide con el último dígito.

```php
$validator->validateCedula('1710034065'); // true
$validator->validateCedula('1710034060'); // false — dígito verificador incorrecto
$validator->validateCedula('2510034065'); // false — código de provincia 25 no válido
$validator->validateCedula('123'); // false — longitud inválida
```

La validación es solo de estructura: no restringe el tercer dígito ni consulta si la cédula existe en el Registro Civil.

### ¿Cómo se valida un RUC?

`validateRuc()` valida únicamente la estructura y aplica las mismas reglas a todos los tipos de RUC (persona natural, entidad pública, sociedad privada o extranjera):

1. Tiene exactamente 13 caracteres.
2. Los dos primeros dígitos son un código de provincia válido: del `01` al `24`, o `30` (extranjeros).
3. Los 3 últimos dígitos (código de establecimiento), leídos como número, son mayores que cero: `000` no es válido, por lo general se usa `001`.

No distingue el tipo de RUC por el tercer dígito, no verifica la cédula de un RUC de persona natural, no aplica un dígito verificador módulo 10 u 11 ni consulta al SRI si el RUC existe.

```php
$validator->validateRuc('1790012356001'); // true
$validator->validateRuc('1710034065001'); // true — cédula + establecimiento 001
$validator->validateRuc('1790012356000'); // false — establecimiento 000
$validator->validateRuc('2590012356001'); // false — código de provincia 25 no válido
$validator->validateRuc('179001235600'); // false — longitud inválida
```

### Formatos de placas en Ecuador

| Tipo                 | Formato                                                                 | Ejemplo   | Constante                                  |
| -------------------- | ----------------------------------------------------------------------- | --------- | ------------------------------------------ |
| Auto                 | 3 letras + 4 dígitos; la primera letra no puede ser D, F ni Z           | `PBA0389` | `EcValidator::VALIDATE_PLACA_CAR`          |
| Moto                 | 2 letras + 3 dígitos + 1 letra; la primera letra no puede ser D, F ni Z | `AA012E`  | `EcValidator::VALIDATE_PLACA_MOTO`         |
| Diplomática          | `CC`, `CD`, `OI` o `AT` + 4 dígitos                                     | `CD0012`  | `EcValidator::VALIDATE_PLACA_DIPLOMATIC`   |
| Internación temporal | `IT` + 4 dígitos                                                        | `IT0654`  | `EcValidator::VALIDATE_PLACA_TEMPORARY`    |
| Fuerzas Armadas      | `FT` o `FN` + 1 letra + 4 dígitos, o `FAE` + 4 dígitos                  | `FTA1234` | `EcValidator::VALIDATE_PLACA_ARMED_FORCES` |

Todas se escriben sin guion y con letras de la A a la Z sin tildes. Sin constante (o con `EcValidator::VALIDATE_GENERAL`) `validatePlaca()` acepta cualquiera de estos formatos.

```php
$validator->validatePlaca('PBA0389', EcValidator::VALIDATE_PLACA_CAR); // true
$validator->validatePlaca('DBA0389', EcValidator::VALIDATE_PLACA_CAR); // false — la primera letra no puede ser D
$validator->validatePlaca('AA012E', EcValidator::VALIDATE_PLACA_MOTO); // true
$validator->validatePlaca('CD0012', EcValidator::VALIDATE_PLACA_DIPLOMATIC); // true
$validator->validatePlaca('IT0654', EcValidator::VALIDATE_PLACA_TEMPORARY); // true
$validator->validatePlaca('FTA1234', EcValidator::VALIDATE_PLACA_ARMED_FORCES); // true
$validator->validatePlaca('FAE1234', EcValidator::VALIDATE_PLACA_ARMED_FORCES); // true
$validator->validatePlaca('FAB1234', EcValidator::VALIDATE_PLACA_ARMED_FORCES); // false — FT, FN o FAE
$validator->validatePlaca('IX000A'); // true — cualquier tipo (moto)
$validator->validatePlaca('ABC-1234'); // false — no se acepta el guion
```

## Ejemplos

### Validar cédula, RUC y placas en Laravel

Si usas Laravel, revisa el paquete [insoutt/ec-validator-laravel](https://github.com/insoutt/ec-validator-laravel), una extensión de este paquete que ofrece reglas de validación listas para usar en los validadores de Laravel.

### Validar un formulario en PHP

```php
require 'vendor/autoload.php';

use Insoutt\EcValidator\EcValidator;

$validator = EcValidator::make();
$errores = [];

if (!$validator->validateCellphone($_POST['celular'] ?? '', EcValidator::VALIDATE_NATIONAL)) {
    $errores['celular'] = $validator->getError();
}

if (!$validator->validatePlaca($_POST['placa'] ?? '')) {
    $errores['placa'] = $validator->getError();
}

if ($errores) {
    http_response_code(422);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['errores' => $errores], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode(['ok' => true]);
```

## Testing

Al clonar el repositorio en tu máquina local puedes ejecutar el siguiente comando para ejecutar las pruebas.

```bash
composer test
```

**TIP:** Si deseas conocer mejor el funcionamiento de cada método es recomendable revisar los distintos ejemplos disponibles en `tests/EcValidatorTest.php`.

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](https://github.com/spatie/.github/blob/main/CONTRIBUTING.md) for details.

## Créditos

- [insoutt](https://github.com/insoutt)
- [All Contributors](../../contributors)

## Contacto
- 𝕏 (Twitter): [@insoutt](http://x.com/insoutt)

## Support us


## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
