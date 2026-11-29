<?php

namespace Insoutt\EcValidator\Tests;

use Insoutt\EcValidator\PlacaValidator;

class PlacaDiplomaticValidatorTest extends TestCase
{
    public function test_placa_is_not_string()
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('La placa debe ser un string');
        (new PlacaValidator(120012))->validateDiplomatic();
    }

    public function test_placa_has_invalid_length()
    {
        $this->expectException(\LengthException::class);
        $this->expectExceptionMessage('La placa debe ser de 6 caracteres');
        (new PlacaValidator('CD00123'))->validateDiplomatic();
    }

    public function test_placa_is_invalid()
    {
        $invalid = ['XX0012', 'IT0012', 'CD00A2', 'CDA012', 'cd0012', 'Cd0012', '120012'];

        foreach ($invalid as $placa) {
            try {
                (new PlacaValidator($placa))->validateDiplomatic();
                $this->fail("La placa {$placa} no debería ser válida");
            } catch (\InvalidArgumentException $th) {
                $this->assertSame("La placa {$placa} no es válida", $th->getMessage());
            }
        }
    }

    public function test_placa_with_non_ascii_lookalikes_is_invalid()
    {
        foreach (['ÇD001', 'CD００12', 'CÐ0012', 'ÇD0012'] as $placa) {
            try {
                (new PlacaValidator($placa))->validateDiplomatic();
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
            (new PlacaValidator('CC0012'))->validateDiplomatic(),
            (new PlacaValidator('CD0012'))->validateDiplomatic(),
            (new PlacaValidator('OI0012'))->validateDiplomatic(),
            (new PlacaValidator('AT0012'))->validateDiplomatic(),
            (new PlacaValidator('CD9999'))->validateDiplomatic(),
        ];

        $result = array_filter($validations, function ($value) {
            return ! $value;
        });
        $this->assertSame(0, count($result));
    }
}
