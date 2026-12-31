<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * Pengaman: pengujian tidak boleh pernah menyentuh basis data pengembangan
     * ("luma"). Semua pengujian wajib berjalan pada "luma_testing".
     */
    protected function setUp(): void
    {
        $database = $_ENV['DB_DATABASE']
            ?? $_SERVER['DB_DATABASE']
            ?? getenv('DB_DATABASE');

        if ($database !== 'luma_testing') {
            throw new RuntimeException(
                'Pengujian dibatalkan: DB_DATABASE harus "luma_testing", ditemukan "'
                .($database ?: 'kosong').'". Periksa phpunit.xml dan .env.testing.'
            );
        }

        parent::setUp();
    }
}
