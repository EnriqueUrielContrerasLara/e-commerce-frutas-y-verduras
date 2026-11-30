<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Dashboard;
use App\Models\Inventory;
use App\Models\Pricing;
use App\Models\SalesReport;
use Illuminate\Database\Eloquent\Model;
use Tests\TestCase;

class AdminModulesTest extends TestCase
{
    /**
     * The root URL must redirect to the dashboard.
     */
    public function test_root_redirects_to_dashboard(): void
    {
        $this->get('/')->assertRedirect('/dashboard');
    }

    /**
     * Every administrative module must be reachable and render its own view.
     */
    public function test_all_admin_modules_are_accessible(): void
    {
        $modules = [
            'dashboard' => 'Transacciones recientes',
            'inventory.index' => 'Código / SKU',
            'customers.index' => 'Identificación',
            'pricing.index' => 'Historial de precios',
            'sales-reports.index' => 'Reporte por producto',
        ];

        foreach ($modules as $route => $marker) {
            $this->get(route($route))
                ->assertOk()
                ->assertSee($marker);
        }
    }

    /**
     * All module views must be rendered inside the shared administrative layout.
     */
    public function test_views_extend_the_shared_admin_layout(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertSee('id="page-wrapper"', false);
        $response->assertSee('id="side-menu"', false);
    }

    /**
     * The sidebar must link to every module using named routes.
     */
    public function test_sidebar_links_to_every_module(): void
    {
        $response = $this->get(route('dashboard'));

        foreach (['dashboard', 'inventory.index', 'customers.index', 'pricing.index', 'sales-reports.index'] as $route) {
            $response->assertSee(route($route), false);
        }
    }

    /**
     * Every module must expose its own Eloquent model.
     */
    public function test_each_module_has_an_eloquent_model(): void
    {
        $models = [
            Dashboard::class,
            Inventory::class,
            Customer::class,
            Pricing::class,
            SalesReport::class,
        ];

        foreach ($models as $model) {
            $this->assertTrue(class_exists($model), "{$model} does not exist.");
            $this->assertTrue(is_subclass_of($model, Model::class), "{$model} is not an Eloquent model.");
        }
    }
}
