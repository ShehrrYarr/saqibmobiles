{{--
    Blurred "Under Maintenance" overlay.
    @include('partials.maintenance_overlay', ['id' => 'x', 'dismissible' => true, 'visible' => false])
    - dismissible: shows an OK button that hides the overlay; otherwise a "Go to Dashboard" button
    - visible: shown on page load
--}}
@php
    $overlayId = $id ?? 'maintenanceOverlay';
    $dismissible = $dismissible ?? false;
    $visible = $visible ?? true;
@endphp

@once
    <style>
        .maintenance-overlay { position: fixed; top: 0; right: 0; bottom: 0; left: 0; z-index: 2000; display: none; align-items: center;
            justify-content: center; padding: 1rem; background: rgba(30, 30, 45, 0.35);
            -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px); }
        .maintenance-overlay.show { display: flex; }
        .maintenance-overlay .maintenance-card { background: #fff; border-radius: 12px; max-width: 420px; width: 100%;
            padding: 2rem 1.75rem; text-align: center; box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25); }
        .maintenance-overlay .maintenance-icon { width: 64px; height: 64px; border-radius: 50%; margin: 0 auto 1rem;
            display: flex; align-items: center; justify-content: center; background: #fff4e5; color: #ff9149; font-size: 30px; }
        .maintenance-overlay h4 { font-weight: 600; margin-bottom: .75rem; }
        .maintenance-overlay p { color: #6b6f82; margin-bottom: 1.5rem; }
    </style>
@endonce

<div class="maintenance-overlay {{ $visible ? 'show' : '' }}" id="{{ $overlayId }}" role="alertdialog" aria-modal="true"
    aria-labelledby="{{ $overlayId }}Title">
    <div class="maintenance-card">
        <div class="maintenance-icon"><i class="fa fa-wrench"></i></div>
        <h4 id="{{ $overlayId }}Title">{{ \App\Support\FeatureLock::TITLE }}</h4>
        <p>{{ \App\Support\FeatureLock::MESSAGE }}</p>
        @if ($dismissible)
            <button type="button" class="btn btn-primary px-3"
                onclick="document.getElementById('{{ $overlayId }}').classList.remove('show')">OK</button>
        @else
            <a href="{{ route('user.index') }}" class="btn btn-primary px-3">Go to Dashboard</a>
        @endif
    </div>
</div>
