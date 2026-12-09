@extends('user_navbar')
@section('content')
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="content-wrapper">
            <div class="content-header row"></div>
            <div class="content-body">

                <div class="col-12 latest-update-tracking mt-1">
                    <div class="card">
                        <div class="card-header latest-update-heading d-flex justify-content-between align-items-center flex-wrap">
                            <h4 class="latest-update-heading-title text-bold-500 mb-1">Mobile History</h4>

                            <form method="GET" action="{{ route('mobileHistory') }}" class="d-flex align-items-center mb-1">
                                <input type="text" name="search" class="form-control mr-1" style="min-width: 280px;"
                                    placeholder="Search IMEI, mobile name, customer or vendor" value="{{ $search }}">
                                <button type="submit" class="btn btn-primary mr-1">
                                    <i class="feather icon-search"></i> Search
                                </button>
                                @if ($search !== '')
                                    <a href="{{ route('mobileHistory') }}" class="btn btn-secondary">Clear</a>
                                @endif
                            </form>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Added at</th>
                                        <th>Mobile Name</th>
                                        <th>IMEI#</th>
                                        <th>Added by</th>
                                        <th>Current Shop</th>
                                        <th>Bought From</th>
                                        <th>Status</th>
                                        <th>Events</th>
                                        <th>History</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($mobiles as $item)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('Y-m-d / h:i') }}</td>
                                            <td>{{ $item->displayName() }}</td>
                                            <td>{{ $item->imei_number }}</td>
                                            <td>{{ optional($item->original_owner)->name ?? 'N/A' }}</td>
                                            <td>{{ optional($item->user)->name ?? 'N/A' }}</td>
                                            <td>{{ $item->seller_name ?? '-' }}</td>
                                            <td>
                                                @if ($item->availability == 'Available')
                                                    <span class="badge badge-primary">{{ $item->availability }}</span>
                                                @elseif ($item->availability == 'Sold')
                                                    <span class="badge badge-success">{{ $item->availability }}</span>
                                                @elseif ($item->availability == 'Pending')
                                                    <span class="badge badge-warning">{{ $item->availability }}</span>
                                                @else
                                                    <span class="badge badge-danger">{{ $item->availability }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $item->histories_count }}</td>
                                            <td>
                                                <a href="{{ route('mobileHistoryShow', $item->id) }}" class="btn btn-sm btn-info">
                                                    <i class="feather icon-clock"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center">No mobiles found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="card-body pt-1 d-flex justify-content-between align-items-center flex-wrap">
                            <small class="text-muted">
                                Showing {{ $mobiles->firstItem() ?? 0 }}–{{ $mobiles->lastItem() ?? 0 }} of {{ $mobiles->total() }} mobiles
                            </small>
                            {{ $mobiles->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
