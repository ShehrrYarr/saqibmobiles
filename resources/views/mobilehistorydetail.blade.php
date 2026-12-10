@extends('user_navbar')
@section('content')
    <style>
        .mh-timeline { list-style: none; padding-left: 0; position: relative; margin: 0; }
        .mh-timeline:before { content: ''; position: absolute; left: 17px; top: 0; bottom: 0; width: 2px; background: #e3e6ea; }
        .mh-timeline li { position: relative; padding-left: 52px; margin-bottom: 1.5rem; }
        .mh-timeline .mh-dot { position: absolute; left: 0; top: 0; width: 36px; height: 36px; border-radius: 50%;
            color: #fff; display: flex; align-items: center; justify-content: center; font-size: 16px; }
        .mh-dot.added { background: #1e9ff2; }
        .mh-dot.sold { background: #28d094; }
        .mh-dot.restored { background: #ff9149; }
        .mh-pictures img { width: 110px; height: 110px; object-fit: cover; }
    </style>

    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="content-wrapper">
            <div class="content-header row"></div>
            <div class="content-body">

                <div class="mt-1 mb-1">
                    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('mobileHistory') }}" class="btn btn-secondary btn-sm">
                        <i class="feather icon-arrow-left"></i> Back
                    </a>
                </div>

                <div class="row">
                    {{-- Mobile details --}}
                    <div class="col-xl-4 col-lg-5 col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">{{ $mobile->displayName() }}</h4>
                            </div>
                            <div class="card-body pt-0">
                                <table class="table table-sm table-borderless mb-0">
                                    <tr><th>IMEI#</th><td style="word-break: break-all;">{{ $mobile->imei_number }}</td></tr>
                                    <tr><th>Company</th><td>{{ optional($mobile->company)->name ?? 'N/A' }}</td></tr>
                                    <tr><th>Group</th><td>{{ optional($mobile->group)->name ?? 'N/A' }}</td></tr>
                                    <tr><th>SIM Lock</th><td>{{ $mobile->sim_lock }}</td></tr>
                                    <tr><th>Color</th><td>{{ $mobile->color }}</td></tr>
                                    <tr><th>Storage</th><td>{{ $mobile->storage }}</td></tr>
                                    <tr><th>Battery Health</th><td>{{ $mobile->battery_health ?? '-' }}</td></tr>
                                    <tr><th>Cost Price</th><td>{{ $mobile->cost_price }}</td></tr>
                                    <tr><th>Selling Price</th><td>{{ $mobile->selling_price }}</td></tr>
                                    <tr><th>Status</th><td>{{ $mobile->availability }}</td></tr>
                                    <tr><th>Added by</th><td>{{ optional($mobile->original_owner)->name ?? 'N/A' }}</td></tr>
                                    <tr><th>Current Shop</th><td>{{ optional($mobile->user)->name ?? 'N/A' }}</td></tr>
                                </table>
                            </div>
                        </div>

                        {{-- Bought from --}}
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Bought From (Customer/Vendor)</h4>
                            </div>
                            <div class="card-body pt-0">
                                @if ($mobile->seller_name)
                                    <table class="table table-sm table-borderless">
                                        <tr><th>Name</th><td>{{ $mobile->seller_name }}</td></tr>
                                        <tr><th>Phone</th><td>{{ $mobile->seller_phone }}</td></tr>
                                        <tr><th>Address</th><td>{!! nl2br(e($mobile->seller_address)) !!}</td></tr>
                                    </table>
                                    @if (!empty($mobile->seller_pictures))
                                        <div class="mh-pictures d-flex flex-wrap">
                                            @foreach ($mobile->seller_pictures as $picture)
                                                @php($pictureUrl = route('mobileHistoryPicture', [$mobile->id, $loop->index]))
                                                <a href="{{ $pictureUrl }}" target="_blank" class="mr-1 mb-1">
                                                    <img src="{{ $pictureUrl }}" class="rounded border" alt="Picture {{ $loop->iteration }}">
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                @else
                                    <p class="text-muted mb-0">No customer/vendor details were recorded for this mobile.</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Timeline --}}
                    <div class="col-xl-8 col-lg-7 col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">History</h4>
                            </div>
                            <div class="card-body">
                                @if ($histories->isEmpty())
                                    <p class="text-muted mb-0">No history recorded for this mobile yet.</p>
                                @else
                                    <ul class="mh-timeline">
                                        @foreach ($histories as $history)
                                            <li>
                                                @if ($history->event === 'added')
                                                    <span class="mh-dot added"><i class="feather icon-plus"></i></span>
                                                    <h5 class="mb-0">Added to inventory</h5>
                                                @elseif ($history->event === 'sold')
                                                    <span class="mh-dot sold"><i class="feather icon-shopping-cart"></i></span>
                                                    <h5 class="mb-0">Sold{{ $history->customer_name ? ' to ' . $history->customer_name : '' }}</h5>
                                                @elseif ($history->event === 'restored')
                                                    <span class="mh-dot restored"><i class="feather icon-rotate-ccw"></i></span>
                                                    <h5 class="mb-0">Restored{{ $history->availability ? ' (now ' . $history->availability . ')' : '' }}</h5>
                                                @endif

                                                <small class="text-muted">
                                                    {{ $history->occurred_at ? $history->occurred_at->format('d M Y, h:i A') : 'Date unknown' }}
                                                    &middot; by {{ $history->performerName() }}
                                                    @if ($history->is_backfilled)
                                                        &middot; <em>from existing records</em>
                                                    @endif
                                                </small>

                                                <div class="mt-50">
                                                    @if ($history->event === 'added')
                                                        Cost Price: <strong>{{ $history->cost_price }}</strong>
                                                        @if ($history->selling_price !== null)
                                                            &nbsp;|&nbsp; Selling Price: <strong>{{ $history->selling_price }}</strong>
                                                        @endif
                                                        @if ($mobile->seller_name)
                                                            <br>Bought from: <strong>{{ $mobile->seller_name }}</strong> ({{ $mobile->seller_phone }})
                                                        @endif
                                                    @elseif ($history->event === 'sold')
                                                        Selling Price: <strong>{{ $history->selling_price }}</strong>
                                                        &nbsp;|&nbsp; Cost Price: <strong>{{ $history->cost_price }}</strong>
                                                        @if ($history->selling_price !== null && $history->cost_price !== null)
                                                            &nbsp;|&nbsp; Profit: <strong>{{ $history->selling_price - $history->cost_price }}</strong>
                                                        @endif
                                                    @elseif ($history->event === 'restored')
                                                        @if ($history->customer_name)
                                                            Previous customer: <strong>{{ $history->customer_name }}</strong><br>
                                                        @endif
                                                        Cost Price: {{ $history->old_cost_price }} &rarr; <strong>{{ $history->cost_price }}</strong>
                                                        &nbsp;|&nbsp; Selling Price: {{ $history->old_selling_price }} &rarr; <strong>{{ $history->selling_price }}</strong>
                                                    @endif
                                                </div>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
