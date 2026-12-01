<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class UserPolicyTest extends TestCase
{
    public function test_administrador_puede_crear_usuarios(): void
    {
        $admin = new User(['role' => 'administrador']);

        $this->assertTrue(
            Gate::forUser($admin)->allows('create', User::class)
        );
    }

    public function test_gerente_puede_editar_clientes(): void
    {
        $gerente = new User(['role' => 'gerente']);
        $cliente = new User(['role' => 'cliente']);

        $this->assertTrue(
            Gate::forUser($gerente)->allows('update', $cliente)
        );
    }

    public function test_gerente_no_puede_editar_administradores(): void
    {
        $gerente = new User(['role' => 'gerente']);
        $admin = new User(['role' => 'administrador']);

        $this->assertFalse(
            Gate::forUser($gerente)->allows('update', $admin)
        );
    }

    public function test_cliente_no_puede_editar_usuarios(): void
    {
        $cliente = new User(['role' => 'cliente']);
        $otroCliente = new User(['role' => 'cliente']);

        $this->assertFalse(
            Gate::forUser($cliente)->allows('update', $otroCliente)
        );
    }

    public function test_solo_administrador_puede_ver_dashboard(): void
    {
        $admin = new User(['role' => 'administrador']);
        $gerente = new User(['role' => 'gerente']);
        $cliente = new User(['role' => 'cliente']);

        $this->assertTrue(
            Gate::forUser($admin)->allows('viewDashboard', User::class)
        );

        $this->assertFalse(
            Gate::forUser($gerente)->allows('viewDashboard', User::class)
        );

        $this->assertFalse(
            Gate::forUser($cliente)->allows('viewDashboard', User::class)
        );
    }

    public function test_administrador_no_puede_eliminarse_a_si_mismo(): void
    {
        $admin = new User(['role' => 'administrador']);
        $admin->id = 1;

        $this->assertFalse(
            Gate::forUser($admin)->allows('delete', $admin)
        );
    }
}
