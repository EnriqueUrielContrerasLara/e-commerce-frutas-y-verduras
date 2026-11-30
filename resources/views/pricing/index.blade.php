@extends('layouts.admin')

@section('title', 'Administración de precios')

@section('content')
<div class="wrapper wrapper-content animated fadeInRight">

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Administración de precios</h5>
                    <div class="ibox-tools">
                        <a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                    </div>
                </div>
                <div class="ibox-content">
                    <p class="text-muted m-b-md">
                        Consulta de precios vigentes, precios anteriores e historial de actualizaciones.
                    </p>

                    <form method="GET" action="{{ route('pricing.index') }}" class="form-inline m-b-md">
                        <div class="form-group m-r-sm">
                            <input type="text" name="search" class="form-control" placeholder="Buscar producto...">
                        </div>
                        <div class="form-group m-r-sm">
                            <select name="price_category" class="form-control">
                                <option value="">Todas las categorías de precio</option>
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
                                    <th>Categoría de precio</th>
                                    <th>Precio actual</th>
                                    <th>Precio anterior</th>
                                    <th>Última actualización</th>
                                    <th class="text-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        No hay precios registrados.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Historial de precios</h5>
                </div>
                <div class="ibox-content">
                    <div class="text-center" style="padding: 40px 0;">
                        <i class="fa fa-history fa-3x text-muted"></i>
                        <p class="m-t-md">El historial de cambios de precio se mostrará cuando exista información disponible.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
