<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use Backpack\CRUD\app\Library\Widget;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class VentaDiariaCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class VentaDiariaCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     * 
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\App\Models\VentaDiaria::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/venta-diaria');
        CRUD::setEntityNameStrings('venta diaria', 'ventas diarias');
    }

    /**
     * Define what happens when the List operation is loaded.
     * 
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::column('fecha')->type('date');
        CRUD::column('contado')->type('number')->prefix('$');
        CRUD::column('transferencia')->type('number')->prefix('$');
        CRUD::column('tarjeta')->type('number')->prefix('$');
        CRUD::column('total')->type('number')->prefix('$');


        //widgets


        $ventaSemanal = \App\Models\VentaDiaria::whereBetween('fecha', [
            Carbon::now()->startOfWeek(),  // por defecto empieza en lunes
            Carbon::now()->endOfDay()
        ])->sum('total');

        $ventaTransferenciaSemanal = \App\Models\VentaDiaria::whereBetween('fecha', [
            Carbon::now()->startOfWeek(),  // por defecto empieza en lunes
            Carbon::now()->endOfDay()
        ])->sum('transferencia');
        $ventaContadoSemanal = \App\Models\VentaDiaria::whereBetween('fecha', [
            Carbon::now()->startOfWeek(),  // por defecto empieza en lunes
            Carbon::now()->endOfDay()
        ])->sum('contado');
        $ventaTarjetaSemanal = \App\Models\VentaDiaria::whereBetween('fecha', [
            Carbon::now()->startOfWeek(),  // por defecto empieza en lunes
            Carbon::now()->endOfDay()
        ])->sum('tarjeta');

        //add div row using 'div' widget and make other widgets inside it to be in a row
        if ($ventaSemanal != 0) {
            Widget::add()->to('before_content')->type('div')->class('row')->content([

                //widget made using fluent syntax
                Widget::make()
                    ->type('progress')
                    ->class('card border-0 mb-4 text-white bg-primary')
                    ->progressClass('progress-bar')
                    ->value('$' . number_format($ventaSemanal, 0, '.', '.'))
                    ->hint(Carbon::now()->startOfWeek()->format('d M Y') . '-' . Carbon::now()->endOfWeek()->format('d M Y'))
                    ->description('Ventas total en esta semana')
                    ->progress(100 * (int) $ventaSemanal / 1000),

                Widget::make()
                    ->type('progress')
                    ->class('card border-0 mb-4 text-white bg-light')
                    ->progressClass('progress-bar')
                    ->hint(Carbon::now()->startOfWeek()->format('d M Y') . '-' . Carbon::now()->endOfWeek()->format('d M Y'))
                    ->value('$' . number_format($ventaContadoSemanal, 0, '.', '.'))
                    ->description('Ventas contado semanal')
                    ->progressClass('bg-success')
                    ->progress(100 * (int) $ventaContadoSemanal / $ventaSemanal),
                Widget::make()
                    ->type('progress')
                    ->class('card border-0 mb-4 text-white bg-light')
                    ->progressClass('progress-bar')
                    ->hint(Carbon::now()->startOfWeek()->format('d M Y') . '-' . Carbon::now()->endOfWeek()->format('d M Y'))
                    ->value('$' . number_format($ventaTransferenciaSemanal, 0, '.', '.'))
                    ->description('Ventas transf semanal')
                    ->progressClass('bg-info')
                    ->progress(100 * (int) $ventaTransferenciaSemanal / $ventaSemanal),
                Widget::make()
                    ->type('progress')
                    ->class('card border-0 mb-4 text-white bg-light')
                    ->progressClass('progress-bar')
                    ->hint(Carbon::now()->startOfWeek()->format('d M Y') . '-' . Carbon::now()->endOfWeek()->format('d M Y'))
                    ->value('$' . number_format($ventaTarjetaSemanal, 0, '.', '.'))
                    ->description('Ventas tarjeta semanal')
                    ->progressClass('bg-danger')
                    ->progress(100 * (int) $ventaTarjetaSemanal / $ventaSemanal),
            ]);
        }

        /**
         * Columns can be defined using the fluent syntax:
         * - CRUD::column('price')->type('number');
         */
    }

    /**
     * Define what happens when the Create operation is loaded.
     * 
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        CRUD::setFromDb(); // set fields from db columns.

        /**
         * Fields can be defined using the fluent syntax:
         * - CRUD::field('price')->type('number');
         */
    }

    /**
     * Define what happens when the Update operation is loaded.
     * 
     * @see https://backpackforlaravel.com/docs/crud-operation-update
     * @return void
     */
    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }
}
