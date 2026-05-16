<?php

namespace App\Http\Controllers\Admin;

use App;
use Backpack\CRUD\app\Library\Widget;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Carbon\Carbon;

/**
 * Class VentaCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class VentaCrudController extends CrudController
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
        CRUD::setModel(\App\Models\Venta::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/venta');
        CRUD::setEntityNameStrings('venta', 'ventas');
    }

    /**
     * Define what happens when the List operation is loaded.
     * 
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::column('id_descripcion')
            ->label('Descripcion')
            ->type('select')
            ->entity('descripcion')
            ->attribute('nombre');

        CRUD::column('id_marca')
            ->label('Marca')
            ->type('select')
            ->entity('marca')
            ->attribute('nombre');
        CRUD::column('precio')
            ->prefix('$');
        CRUD::column('contado')
            ->label('Medio de pago')
            ->type('radio')
            ->options(
                [
                    1 => 'Contado',
                    2 => 'Transferencia/ Debito',
                    3 => "Tuya",
                    4 => "Naranja",
                    5 => "Nave",

                ]
            )
            ->wrapper([  //estilos
                'element' => 'span',
                'class' => function ($crud, $column, $entry, $related_key) {
                    if (($entry->contado) == 1) {
                        return 'badge bg-success';
                    }
                    if (($entry->contado) == 2) {
                        return 'badge bg-info';
                    }
                    return 'badge bg-danger';
                },
            ]);
        CRUD::column('created_at')
            ->label('Fecha')
            ->type('date')
            ->wrapper([
                'element' => 'span',
                'class' => function ($crud, $column, $entry) {
                    return Carbon::parse($entry->created_at)->isToday() ? 'text-success' : '';
                },
            ]);
        ;
        CRUD::column('genero')
            ->label('Genero')
            ->type('radio')
            ->options(
                [
                    1 => 'Mujer',
                    2 => 'Hombre',
                    3 => "Unisex",
                ]
            );


        //widgets


        $ventasDiariasCount = \App\Models\Venta::whereDate('created_at', Carbon::today())->count();
        $ventasDiariasContadoCount = \App\Models\Venta::whereDate('created_at', Carbon::today())->where('contado', 1)->count();
        $ventasDiariasTarjetaCount = \App\Models\Venta::whereDate('created_at', Carbon::today())->where('contado', '>', 1)->count();
        $ventasDiariasMujerCount = \App\Models\Venta::whereDate('created_at', Carbon::today())->where('genero', 1)->count();
        $ventasDiariasHombresCount = \App\Models\Venta::whereDate('created_at', Carbon::today())->where('genero', 2)->count();


        //add div row using 'div' widget and make other widgets inside it to be in a row
        if ($ventasDiariasCount != 0) {
            Widget::add()->to('before_content')->type('div')->class('row')->content([

                //widget made using fluent syntax
                Widget::make()
                    ->type('progress')
                    ->class('card border-0 mb-4 text-white bg-primary')
                    ->progressClass('progress-bar')
                    ->value($ventasDiariasCount)
                    ->hint(Carbon::today()->format('d M Y'))
                    ->description('Ventas en el dia de hoy')
                    ->progress(100 * (int) $ventasDiariasCount / 1000),

                Widget::make()
                    ->type('progress')
                    ->class('card border-0 mb-4 text-white bg-light')
                    ->progressClass('progress-bar')
                    ->hint(Carbon::today()->format('d M Y'))
                    ->value($ventasDiariasContadoCount)
                    ->description('Ventas contado hoy')
                    ->progressClass('bg-success')
                    ->progress(100 * (int) $ventasDiariasContadoCount / $ventasDiariasCount),
                Widget::make()
                    ->type('progress')
                    ->class('card border-0 mb-4 text-white bg-light')
                    ->progressClass('progress-bar')
                    ->hint(Carbon::today()->format('d M Y'))
                    ->value($ventasDiariasTarjetaCount)
                    ->description('Ventas tarjeta hoy')
                    ->progressClass('bg-danger')
                    ->progress(100 * (int) $ventasDiariasTarjetaCount / $ventasDiariasCount),
                Widget::make()
                    ->type('card')
                    ->class('card border-0 mb-4 text-white bg-info')
                    ->content([
                        'header' => '<h3>Cantidad de prendas de hombres vendidas</h3>', // optional
                        'body' => '<h2>' . $ventasDiariasHombresCount . '</h2>',
                    ]),
                Widget::make()
                    ->type('card')
                    ->class('card border-0 mb-4 text-white bg-primary')
                    ->content([
                        'header' => '<h3>Cantidad de prendas de mujer vendidas</h3>', // optional
                        'body' => '<h2>' . $ventasDiariasMujerCount . '</h2>',
                    ]),


            ]);
        }
        CRUD::orderBy('created_at', 'desc');
        // CRUD::addClause('where', 'name', '=', 'car');
        /**
         * Columns can be defined using the fluent syntax:
         * - CRUD::column('price')->type('number');
         */
    }

    protected function setupShowOperation()
    {

        CRUD::column('id_descripcion')
            ->label('Descripcion')
            ->type('select')
            ->entity('descripcion')
            ->attribute('nombre');
        CRUD::column('id_marca')
            ->label('Marca')
            ->type('select')
            ->entity('marca')
            ->attribute('nombre');
        CRUD::column('precio')
            ->prefix('$');
        CRUD::column('contado')
            ->label('Medio de pago')
            ->type('radio')
            ->options(
                [
                    1 => 'Contado',
                    2 => 'Transferencia/ Debito',
                    3 => "Tuya",
                    4 => "Naranja",
                    5 => "Nave",

                ]
            )
            ->wrapper([  //estilos
                'element' => 'span',
                'class' => function ($crud, $column, $entry, $related_key) {
                    if (($entry->contado) == 1) {
                        return 'badge bg-success';
                    }
                    if (($entry->contado) == 2) {
                        return 'badge bg-info';
                    }
                    return 'badge bg-danger';
                },
            ]);
        CRUD::column('created_at')
            ->label('Fecha')
            ->type('date')
        ;
        CRUD::column('genero')
            ->label('Genero de la prenda vendida')
            ->type('radio')
            ->options(
                [
                    1 => 'Mujer',
                    2 => 'Hombre',
                    3 => "Unisex",
                ]
            );
    }
    /**
     * Define what happens when the Create operation is loaded.
     * 
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        // CRUD::setFromDb(); // set fields from db columns.
        CRUD::field('id_descripcion')
            ->type('select')
            ->label('Descripcion de la prenda vendida')
            ->hint('Ejemplo: Remera, buzo')
            ->entity('descripcion')
            ->options(function ($query) {
                return $query->orderBy('nombre', 'ASC')->get();
            }); //  you can use this to filter the results show in the select;
        CRUD::field('id_marca')
            ->type('select')
            ->label('Marca de la prenda vendida')
            ->hint('Ejemplo: This Week, OAssian')
            ->entity('marca')
            ->default(2)
            ->options(function ($query) {
                return $query->orderBy('nombre', 'ASC')->get();
            });
        CRUD::field("genero")
            ->label("Indica el genero de la prenda vendida")
            ->default(2)
            ->type("radio")
            ->options(
                [
                    1 => "Mujer",
                    2 => "Hombre",
                    3 => "Unisex",
                ]
            );
        CRUD::field("contado")
            ->label("Indica el metodo de pago")
            ->default(1)
            ->type("radio")
            ->options(
                [
                    1 => 'Contado',
                    2 => 'Transferencia/ Debito',
                    3 => "Tuya",
                    4 => "Naranja",
                    5 => "Nave",

                ]
            );
        CRUD::field('precio')
            ->label('Precio de la prenda vendida')
            ->prefix('$');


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
        CRUD::field('created_at')->type('date')->label('Fecha');

    }
}
