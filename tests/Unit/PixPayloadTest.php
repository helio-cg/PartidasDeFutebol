<?php

namespace Tests\Unit;

use App\Support\PixPayload;
use PHPUnit\Framework\TestCase;

class PixPayloadTest extends TestCase
{
    public function test_it_builds_a_valid_br_code_payload(): void
    {
        $payload = PixPayload::build(
            key: 'pix@partidas.test',
            merchantName: 'Partidas de Futebol',
            merchantCity: 'São Paulo',
            amount: 25,
            txid: 'INV123',
        );

        $this->assertStringStartsWith('000201', $payload);
        $this->assertStringContainsString('br.gov.bcb.pix', $payload);
        $this->assertStringContainsString('pix@partidas.test', $payload);
        $this->assertStringContainsString('540525.00', $payload);
        $this->assertStringContainsString('62100506INV123', $payload);
        $this->assertMatchesRegularExpression('/[0-9A-F]{4}$/', $payload);
    }
}
