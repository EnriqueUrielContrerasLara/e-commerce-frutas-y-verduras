@extends('layouts.admin')

@section('title', 'Control de inventario')

@section('content')
<div class="wrapper wrapper-content animated fadeInRight">

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Control de inventario</h5>
                    <div class="ibox-tools">
                        <a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                    </div>
                </div>
                <div class="ibox-content">
                    <p class="text-muted m-b-md">
                        Administración de productos, existencias y movimientos de inventario.
                    </p>

                    <div class="row m-b-md">
                        <div class="col-md-3">
                            <div class="ibox">
                                <div class="ibox-content">
                                    <h1 class="no-margins">&mdash;</h1>
                                    <small>Total de productos</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="ibox">
                                <div class="ibox-content">
                                    <h1 class="no-margins">&mdash;</h1>
                                    <small>Stock bajo</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="ibox">
                                <div class="ibox-content">
                                    <h1 class="no-margins">&mdash;</h1>
                                    <small>Productos agotados</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="ibox">
                                <div class="ibox-content">
                                    <h1 class="no-margins">&mdash;</h1>
                                    <small>Categorías</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('inventory.index') }}" class="form-inline m-b-md">
                        <div class="form-group m-r-sm">
                            <input type="text" name="search" class="form-control" placeholder="Buscar producto...">
                        </div>
                        <div class="form-group m-r-sm">
                            <select name="category" class="form-control">
                                <option value="">Todas las categorías</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-search"></i> Buscar
                        </button>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Código / SKU</th>
                                    <th>Categoría</th>
                                    <th>Stock</th>
                                    <th>Estado</th>
                                    <th class="text-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        No hay productos registrados en el inventario.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
