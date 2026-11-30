@extends('layouts.admin')

@section('title', 'Gestión de clientes')

@section('content')
<div class="wrapper wrapper-content animated fadeInRight">

    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-title">
                    <h5>Gestión de clientes</h5>
                    <div class="ibox-tools">
                        <a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                    </div>
                </div>
                <div class="ibox-content">
                    <p class="text-muted m-b-md">
                        Consulta y administración de la información de los clientes.
                    </p>

                    <div class="row m-b-md">
                        <div class="col-md-4">
                            <div class="ibox">
                                <div class="ibox-content">
                                    <h1 class="no-margins">&mdash;</h1>
                                    <small>Total de clientes</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="ibox">
                                <div class="ibox-content">
                                    <h1 class="no-margins">&mdash;</h1>
                                    <small>Clientes activos</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="ibox">
                                <div class="ibox-content">
                                    <h1 class="no-margins">&mdash;</h1>
                                    <small>Registrados este mes</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('customers.index') }}" class="form-inline m-b-md">
                        <div class="form-group m-r-sm">
                            <input type="text" name="search" class="form-control" placeholder="Buscar cliente...">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-search"></i> Buscar
                        </button>
                        <button type="button" class="btn btn-default" disabled title="Próximamente">
                            <i class="fa fa-plus"></i> Nuevo cliente
                        </button>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Identificación</th>
                                    <th>Correo electrónico</th>
                                    <th>Teléfono</th>
                                    <th>Estado</th>
                                    <th>Fecha de registro</th>
                                    <th class="text-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        No hay clientes registrados.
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
