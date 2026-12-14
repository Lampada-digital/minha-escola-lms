<?php
namespace Tests\Feature;
use Tests\TestCase;
class PortalTest extends TestCase { public function test_portal_is_available():void { $this->get('/')->assertOk(); } }
