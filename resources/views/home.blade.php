@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    
                    @role('admin')
                        {{ __('Estas logueado como un administrador!') }}
                    @endrole

                    @role('jugador')
                        {{ __('Estas logueado como un jugador!') }}
                    @endrole
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
