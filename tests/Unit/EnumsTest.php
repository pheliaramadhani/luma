<?php

use App\Enums\AccountStatus;
use App\Enums\Role;
use PHPUnit\Framework\TestCase;

class EnumsTest extends TestCase
{
    public function test_peran_memiliki_label_dan_route_dasbor(): void
    {
        $this->assertSame('admin', Role::Admin->value);
        $this->assertSame('user', Role::User->value);
        $this->assertSame('Administrator', Role::Admin->label());
        $this->assertSame('User', Role::User->label());
        $this->assertSame('admin.dashboard', Role::Admin->dashboardRoute());
        $this->assertSame('dashboard', Role::User->dashboardRoute());
        $this->assertSame(['admin', 'user'], Role::values());
    }

    public function test_status_memiliki_label_dan_pemeriksaan_aktif(): void
    {
        $this->assertTrue(AccountStatus::Active->isActive());
        $this->assertFalse(AccountStatus::Suspended->isActive());
        $this->assertFalse(AccountStatus::Deactivated->isActive());
        $this->assertSame('Suspended', AccountStatus::Suspended->label());
        $this->assertSame(
            ['active', 'suspended', 'deactivated'],
            AccountStatus::values()
        );
    }
}
