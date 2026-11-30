@extends('layouts.admin')

@section('title', 'Reportes de ventas')

@section('content')
<div class="wrapper wrapper-content animated fadeInRight">

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Reportes de ventas</h5>
                    <div class="ibox-tools">
                        <a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                    </div>
                </div>
                <div class="ibox-content">
                    <p class="text-muted m-b-md">
                        Resúmenes, historial de ventas y reportes por producto y por cliente.
                    </p>

                    <form method="GET" action="{{ route('sales-reports.index') }}" class="form-inline m-b-md">
                        <div class="form-group m-r-sm">
                            <label class="m-r-xs">Desde</label>
                            <input type="date" name="date_from" class="form-control">
                        </div>
                        <div class="form-group m-r-sm">
                            <label class="m-r-xs">Hasta</label>
                            <input type="date" name="date_to" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-filter"></i> Filtrar
                        </button>
                        <button type="button" class="btn btn-default" disabled title="Próximamente">
                            <i class="fa fa-download"></i> Exportar
                        </button>
                    </form>

                    <div class="row m-b-md">
                        <div class="col-md-4">
                            <div class="ibox">
                                <div class="ibox-content">
                                    <h1 class="no-margins">&mdash;</h1>
                                    <small>Ventas del período</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="ibox">
                                <div class="ibox-content">
                                    <h1 class="no-margins">&mdash;</h1>
                                    <small>Ingresos del período</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="ibox">
                                <div class="ibox-content">
                                    <h1 class="no-margins">&mdash;</h1>
                                    <small>Ticket promedio</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Gráfico de ventas</h5>
                </div>
                <div class="ibox-content">
                    <div class="text-center" style="padding: 60px 0;">
                        <i class="fa fa-line-chart fa-3x text-muted"></i>
                        <p class="m-t-md">Gráfico pendiente de la conexión de datos.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Reporte por producto</h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Unidades vendidas</th>
                                    <th>Ingresos</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        No hay información disponible.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Reporte por cliente</h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Compras</th>
                                    <th>Total gastado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        No hay información disponible.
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
