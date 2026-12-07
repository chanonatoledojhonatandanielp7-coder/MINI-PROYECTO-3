<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class ArteShopAccessTest extends TestCase
{
    public function test_las_rutas_publicas_son_accesibles_sin_autenticacion(): void
    {
        $this->get(route('home'))->assertOk();
        $this->get(route('login'))->assertOk();
    }

    public function test_la_ruta_de_verificacion_otp_sin_sesion_pendiente_redirige_al_login(): void
    {
        $this->get(route('otp.form'))
            ->assertRedirect(route('login'));
    }

    public function test_las_rutas_protegidas_redirigen_al_login_sin_autenticacion(): void
    {
        $protectedRoutes = [
            route('catalogo.panel'),
            route('catalogo.categorias.index'),
            route('catalogo.productos.index'),
            route('dashboard'),
            route('sales.index'),
            route('sales.create'),
            route('sales.show', ['sale' => 1]),
            route('tickets.download', ['ticket' => 1]),
        ];

        foreach ($protectedRoutes as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_un_usuario_autenticado_puede_acceder_al_panel_del_catalogo(): void
    {
        $this->actingAs(new User(['role' => 'cliente']))
            ->get(route('catalogo.panel'))
            ->assertOk();
    }
}
