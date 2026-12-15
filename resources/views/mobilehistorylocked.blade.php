@extends('user_navbar')
@section('content')
    {{-- Shown instead of Mobile History while the feature is locked. The card
         behind the overlay is a placeholder: no history data is sent. --}}
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="content-wrapper">
            <div class="content-header row"></div>
            <div class="content-body">
                <div class="col-12 mt-1" aria-hidden="true">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Mobile History</h4>
                        </div>
                        <div class="card-body">
                            @for ($i = 0; $i < 8; $i++)
                                <div class="d-flex mb-2">
                                    <div class="bg-light rounded mr-2" style="height: 18px; width: 15%;"></div>
                                    <div class="bg-light rounded mr-2" style="height: 18px; width: 25%;"></div>
                                    <div class="bg-light rounded mr-2" style="height: 18px; width: 20%;"></div>
                                    <div class="bg-light rounded" style="height: 18px; width: 30%;"></div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.maintenance_overlay', ['id' => 'historyMaintenanceOverlay', 'dismissible' => false])
@endsection
