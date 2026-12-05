<?php

namespace Tests\Unit;

use App\Enums\AudienceRole;
use App\Enums\StaffRole;
use PHPUnit\Framework\TestCase;

class EnumTest extends TestCase
{
    public function test_legacy_user_types_map_to_audience_roles(): void
    {
        $this->assertSame(AudienceRole::Student, AudienceRole::fromLegacy('öğrenci'));
        $this->assertSame(AudienceRole::Educator, AudienceRole::fromLegacy('eğitimci'));
        $this->assertNull(AudienceRole::fromLegacy('admin'));
        $this->assertTrue(AudienceRole::Educator->requiresVerification());
        $this->assertFalse(AudienceRole::Student->requiresVerification());
        $this->assertFalse(StaffRole::None->isStaff());
    }
}
