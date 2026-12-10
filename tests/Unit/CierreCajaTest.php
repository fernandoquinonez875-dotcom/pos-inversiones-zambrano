<?php

namespace Tests\Unit;

use App\Models\CierreCaja;
use PHPUnit\Framework\TestCase;

class CierreCajaTest extends TestCase
{
    private function cierre(string $estado, ?string $diferencia): CierreCaja
    {
        $cierre = new CierreCaja();
        $cierre->setRawAttributes(['estado' => $estado, 'diferencia' => $diferencia]);

        return $cierre;
    }

    public function test_tipo_de_diferencia_segun_el_signo(): void
    {
        $this->assertSame('faltante', $this->cierre('cerrado', '-25.50')->tipo_diferencia);
        $this->assertSame('sobrante', $this->cierre('cerrado', '10.00')->tipo_diferencia);
        $this->assertSame('cuadrado', $this->cierre('cerrado', '0.00')->tipo_diferencia);
    }

    public function test_un_cierre_abierto_no_tiene_tipo_de_diferencia(): void
    {
        $this->assertNull($this->cierre('abierto', null)->tipo_diferencia);
    }
}
