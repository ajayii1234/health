<?php

namespace Tests;

use App\Support\Cms;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // The CMS caches pages and blocks in static arrays for the life of the
        // process. A real request is one process, but the whole suite shares
        // one, so the cache is cleared between tests.
        Cms::flush();
    }

    protected function tearDown(): void
    {
        Cms::flush();

        parent::tearDown();
    }
}
