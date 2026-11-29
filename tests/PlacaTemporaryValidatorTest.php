<?php

namespace Insoutt\EcValidator\Tests;

use Insoutt\EcValidator\PlacaValidator;

class PlacaTemporaryValidatorTest extends TestCase
{
    public function test_placa_is_not_string()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('La placa debe ser un string');
        (new PlacaValidator(120654))->validateTemporary();
    }

    public function test_placa_has_invalid_length()
    {
        $this->expectException(\LengthException::class);
        $this->expectExceptionMessage('La placa debe ser de 6 caracteres');
        (new PlacaValidator('IT06544'))->validateTemporary();
    }

    public function test_placa_is_invalid()
    {
        $invalid = ['IX0654', 'CD0654', 'IT06A4', 'ITA654', 'it0654', 'It0654', '120654'];

        foreach ($invalid as $placa) {
            try {
                (new PlacaValidator($placa))->validateTemporary();
                $this->fail("La placa {$placa} no debería ser válida");
            } catch (\InvalidArgumentException $th) {
                $this->assertSame("La placa {$placa} no es válida", $th->getMessage());
            }
        }
    }

    public function test_placa_with_non_ascii_lookalikes_is_invalid()
    {
        foreach (['ıT0654', 'IT０６54', 'ÍT065', 'ÍT0654'] as $placa) {
            try {
                (new PlacaValidator($placa))->validateTemporary();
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
            (new PlacaValidator('IT0654'))->validateTemporary(),
            (new PlacaValidator('IT0001'))->validateTemporary(),
            (new PlacaValidator('IT9999'))->validateTemporary(),
        ];

        $result = array_filter($validations, function ($value) {
            return ! $value;
        });
        $this->assertSame(0, count($result));
    }
}
