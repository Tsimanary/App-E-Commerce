@extends('base')

@section('content')
<div class="container">
    <div class="row">

            <div class="col-md-4 mb-4">
                <div class="card shadow-sm bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="menu-icon mdi mdi-account-multiple-plus-outline"></i>
                            <span class="menu-title">Clients</span>
                        </h5>
                        <p class="card-text" style="font-size: 24px;">
                            {{ $data['clients']->count() }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card shadow-sm bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="menu-icon mdi mdi-cart-outline"></i>
                            <span class="menu-title">Vendeurs</span>
                        </h5>
                        <p class="card-text" style="font-size: 24px;">
                            {{ $data['vendeurs']->count() }}
                        </p>
                    </div>
                </div>
            </div>
    </div>
</div>
@endsection
