<?php
namespace Tests\Feature;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
// Substitui o teste de exemplo do Laravel, que não preparava a base de dados.
class ExampleTest extends TestCase {
 use RefreshDatabase;
 public function test_the_application_returns_a_successful_response():void{$this->get('/')->assertOk();}
}
