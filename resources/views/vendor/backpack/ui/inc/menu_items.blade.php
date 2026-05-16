{{-- This file is used for menu items by any Backpack v6 theme --}}
<li class="nav-item"><a class="nav-link" href="{{ backpack_url('dashboard') }}"><i class="la la-home nav-icon"></i> {{ trans('backpack::base.dashboard') }}</a></li>

<x-backpack::menu-item title="Users" icon="la la-question" :link="backpack_url('user')" />
<x-backpack::menu-item title="Marcas" icon="la la-question" :link="backpack_url('marca')" />
<x-backpack::menu-item title="Descripcions" icon="la la-question" :link="backpack_url('descripcion')" />
<x-backpack::menu-item title="Ventas" icon="la la-question" :link="backpack_url('venta')" />
<x-backpack::menu-item title="Venta diarias" icon="la la-question" :link="backpack_url('venta-diaria')" />
<x-backpack::menu-item title="Compras" icon="la la-question" :link="backpack_url('compra')" />