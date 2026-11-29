<?php

namespace Insoutt\EcValidator\Tests;

use Insoutt\EcValidator\Exceptions\ProvinceCodeException;
use Insoutt\EcValidator\PlacaValidator;

class PlacaValidatorTest extends TestCase
{
    public function test_placa_is_not_string()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('La placa debe ser un string');
        (new PlacaValidator(120909))->validate();
    }

    public function test_placa_moto_or_car_is_valid()
    {
        // Validate moto
        $validation = (new PlacaValidator('AB122O'))->validate();
        $this->assertTrue($validation);

        // Validate car
        $validation = (new PlacaValidator('ABC2839'))->validate();
        $this->assertTrue($validation);
    }

    public function test_placa_of_every_type_is_valid()
    {
        $validations = [
            (new PlacaValidator('ABC2839'))->validate(),
            (new PlacaValidator('AB122O'))->validate(),
            (new PlacaValidator('CD0012'))->validate(),
            (new PlacaValidator('IT0654'))->validate(),
            (new PlacaValidator('FTA1234'))->validate(),
            (new PlacaValidator('FNB1234'))->validate(),
            (new PlacaValidator('FAE0001'))->validate(),
        ];

        $result = array_filter($validations, function ($value) {
            return ! $value;
        });
        $this->assertSame(0, count($result));
    }

    public function test_placa_armed_forces_with_three_digits_is_invalid()
    {
        $this->expectException(\InvalidArgumentException::class);
        (new PlacaValidator('FAE123'))->validate();
    }

    public function test_placa_has_invalid_province_code()
    {
        $this->expectException(ProvinceCodeException::class);
        (new PlacaValidator('DBC1234'))->validate();
    }

    public function test_placa_error_message_is_coherent()
    {
        try {
            (new PlacaValidator('AS1209'))->validate();
            $this->fail('La placa no debería ser válida');
        } catch (\InvalidArgumentException $th) {
            $this->assertSame('La placa debe ser de 7 caracteres o La placa AS1209 no es válida', $th->getMessage());
        }
    }

    public function test_placa_with_non_ascii_lookalikes_is_invalid_in_every_type()
    {
        $placas = ['PıA0389', 'ÁBC1234', 'ÁBC123', 'ÁB12C', 'ÇD001', 'ıT065', 'FTÁ123', 'ÉAE0001', 'PBA０389'];
        $methods = ['validate', 'validateCar', 'validateMoto', 'validateDiplomatic', 'validateTemporary', 'validateArmedForces'];

        foreach ($placas as $placa) {
            foreach ($methods as $method) {
                try {
                    (new PlacaValidator($placa))->$method();
                    $this->fail("La placa {$placa} no debería ser válida con {$method}");
                } catch (\InvalidArgumentException $th) {
                    $this->assertTrue(true);
                } catch (\LengthException $th) {
                    $this->assertTrue(true);
                } catch (ProvinceCodeException $th) {
                    $this->assertTrue(true);
                }
            }
        }
    }

    public function test_valid_placa()
    {
        /** Información obtenida de las siguientes fuentes, o mediante búsquedas en internet.
         * Para solicitar eliminar un número de cédula hacerlo mediante
         * la sección de issues en el repositorio de este proyecto.
         *
         *    https://www.comisiontransito.gob.ec/wp-content/uploads/2021/07/REGISTRO-TRÁMITE-PENDIENTES-DE-PLACA-2019-CARROS.pdf
         *    https://transitopasaje.gob.ec/formulario/RETIRO-PLACAS.pdf
         */
        $validations = [
            (new PlacaValidator('TBB7233'))->validate(),
            (new PlacaValidator('PCM3929'))->validate(),
            (new PlacaValidator('POW0063'))->validate(),
            (new PlacaValidator('PCD2241'))->validate(),
            (new PlacaValidator('KBA0137'))->validate(),
            (new PlacaValidator('GSA2403'))->validate(),
            (new PlacaValidator('GCA7154'))->validate(),
            (new PlacaValidator('IV678C'))->validate(),
            (new PlacaValidator('IX609C'))->validate(),
            (new PlacaValidator('IX617C'))->validate(),
            (new PlacaValidator('IX619C'))->validate(),
            (new PlacaValidator('IZ006P'))->validate(),
            (new PlacaValidator('IZ007P'))->validate(),
        ];

        $result = array_filter($validations, function ($value) {
            return ! $value;
        });
        $this->assertSame(0, count($result));
    }
}
