<?php

namespace Tests\Unit;

use App\Support\Initials;
use PHPUnit\Framework\TestCase;

class InitialsTest extends TestCase
{
    public function test_it_uses_first_and_last_name_initials(): void
    {
        $this->assertSame('ET', Initials::of('Emmanuel Tunde'));
    }

    public function test_it_skips_honorifics(): void
    {
        $this->assertSame('KO', Initials::of('Dr. Kelechi Obi'));
        $this->assertSame('TA', Initials::of('Ms. Taslimah Adebimpe Adeogun'));
        $this->assertSame('RO', Initials::of('Dr Reuben Okwunjo'));
    }

    public function test_it_handles_single_names(): void
    {
        $this->assertSame('A', Initials::of('Amina'));
    }

    public function test_it_falls_back_when_no_name_is_given(): void
    {
        $this->assertSame('EM', Initials::of('   '));
        $this->assertSame('EM', Initials::of('Dr.'));
    }
}
