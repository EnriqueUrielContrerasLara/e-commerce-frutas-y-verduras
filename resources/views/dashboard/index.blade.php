@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="wrapper wrapper-content animated fadeInRight">

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Resumen general</h5>
                </div>
                <div class="ibox-content">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="ibox">
                                <div class="ibox-content">
                                    <h1 class="no-margins">&mdash;</h1>
                                    <div class="stat-percent font-bold text-muted">Sin datos</div>
                                    <small>Ventas totales</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="ibox">
                                <div class="ibox-content">
                                    <h1 class="no-margins">&mdash;</h1>
                                    <div class="stat-percent font-bold text-muted">Sin datos</div>
                                    <small>Ingresos</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="ibox">
                                <div class="ibox-content">
                                    <h1 class="no-margins">&mdash;</h1>
                                    <div class="stat-percent font-bold text-muted">Sin datos</div>
                                    <small>Clientes</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="ibox">
                                <div class="ibox-content">
                                    <h1 class="no-margins">&mdash;</h1>
                                    <div class="stat-percent font-bold text-muted">Sin datos</div>
                                    <small>Productos en inventario</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info m-t">
                        <i class="fa fa-info-circle"></i>
                        Este tablero está preparado para mostrar indicadores de ventas, ingresos,
                        clientes e inventario. Los valores aparecerán una vez se conecten las fuentes de datos.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Evolución de ventas</h5>
                </div>
                <div class="ibox-content">
                    <div class="text-center" style="padding: 60px 0;">
                        <i class="fa fa-area-chart fa-3x text-muted"></i>
                        <p class="m-t-md">Gráfico de ventas pendiente de la conexión de datos.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Distribución por categoría</h5>
                </div>
                <div class="ibox-content">
                    <div class="text-center" style="padding: 60px 0;">
                        <i class="fa fa-pie-chart fa-3x text-muted"></i>
                        <p class="m-t-md">Distribución pendiente de la conexión de datos.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Transacciones recientes</h5>
                </div>
                <div class="ibox-content">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Fecha</th>
                                    <th>Cliente</th>
                                    <th>Producto</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        No hay transacciones registradas.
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
