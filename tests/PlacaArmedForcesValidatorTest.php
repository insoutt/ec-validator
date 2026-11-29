<?php

namespace Insoutt\EcValidator\Tests;

use Insoutt\EcValidator\PlacaValidator;

class PlacaArmedForcesValidatorTest extends TestCase
{
    public function test_placa_is_not_string()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('La placa debe ser un string');
        (new PlacaValidator(1201234))->validateArmedForces();
    }

    public function test_placa_has_invalid_length()
    {
        $this->expectException(\LengthException::class);
        $this->expectExceptionMessage('La placa debe ser de 7 caracteres');
        (new PlacaValidator('FTA123'))->validateArmedForces();
    }

    public function test_placa_with_three_digits_is_invalid()
    {
        $this->expectException(\LengthException::class);
        (new PlacaValidator('FAE123'))->validateArmedForces();
    }

    public function test_placa_is_invalid()
    {
        $invalid = ['FXA1234', 'FTA12B4', 'FT11234', 'FNA123A', 'FAX1234', 'FEA1234', 'fta1234', 'Fta1234', 'fae0001', 'ABC1234'];

        foreach ($invalid as $placa) {
            try {
                (new PlacaValidator($placa))->validateArmedForces();
                $this->fail("La placa {$placa} no debería ser válida");
            } catch (\InvalidArgumentException $th) {
                $this->assertSame("La placa {$placa} no es válida", $th->getMessage());
            }
        }
    }

    public function test_placa_with_non_ascii_lookalikes_is_invalid()
    {
        foreach (['FTÁ123', 'FNı1234', 'ÉAE0001', 'FAE００01'] as $placa) {
            try {
                (new PlacaValidator($placa))->validateArmedForces();
                $this->fail("La placa {$placa} no debería ser válida");
            } catch (\InvalidArgumentException $th) {
                $this->assertTrue(true);
            } catch (\LengthException $th) {
                $this->assertTrue(true);
            }
        }
    }

    public function test_valid_placa()
    {
        $validations = [
            (new PlacaValidator('FTA1234'))->validateArmedForces(),
            (new PlacaValidator('FTZ0001'))->validateArmedForces(),
            (new PlacaValidator('FNB1234'))->validateArmedForces(),
            (new PlacaValidator('FNZ9999'))->validateArmedForces(),
            (new PlacaValidator('FAE0001'))->validateArmedForces(),
            (new PlacaValidator('FAE1234'))->validateArmedForces(),
        ];

        $result = array_filter($validations, function ($value) {
            return ! $value;
        });
        $this->assertSame(0, count($result));
    }
}
