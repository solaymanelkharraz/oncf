@extends('layouts.app')

@section('content')
<div class="hero-section">
    <div class="container position-relative z-index-1">
        <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill fw-bold" style="letter-spacing: 1px;">L'EXPÉRIENCE PREMIUM</span>
        <h1 class="display-3 fw-bold mb-3" style="text-shadow: 0 4px 15px rgba(0,0,0,0.5);">VOYAGEZ AU COEUR DU MAROC</h1>
        <p class="lead mb-0 fs-4" style="text-shadow: 0 2px 10px rgba(0,0,0,0.5);">Réservez vos billets <span class="fw-bold text-orange">Al Boraq</span> au meilleur prix.</p>
    </div>
</div>

<div class="container" style="position: relative; z-index: 20;">
    <div class="search-card p-4 p-md-5 mb-5 mx-auto" style="max-width: 1000px; margin-top: -60px;">
        <form action="{{ route('voyage.search') }}" method="GET" class="row g-4 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold text-muted small text-uppercase"><i class="fas fa-map-marker-alt text-oncf-blue me-2"></i> Ville de départ</label>
                <select name="ville_depart" class="form-select form-select-lg">
                    <option value="Tanger">Tanger</option>
                    <option value="Rabat">Rabat</option>
                    <option value="Casablanca">Casablanca</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold text-muted small text-uppercase"><i class="fas fa-map-pin text-orange me-2"></i> Ville d'arrivée</label>
                <select name="ville_arrivee" class="form-select form-select-lg">
                    <option value="Rabat">Rabat</option>
                    <option value="Casablanca">Casablanca</option>
                    <option value="Marrakech">Marrakech</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-oncf btn-lg w-100 py-3 shadow">
                    RECHERCHER <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </div>
        </form>
    </div>

    <div class="d-flex justify-content-between align-items-end mb-4 mt-5">
        <h3 class="text-dark fw-bold mb-0">
            <span style="color: var(--primary-blue);">OFFRES</span> <span class="text-orange">SPÉCIALES</span>
        </h3>
        <a href="{{ route('voyage.form') }}" class="text-decoration-none fw-bold" style="color: var(--primary-blue);">Voir tout <i class="fas fa-chevron-right ms-1 small"></i></a>
    </div>
    
    <div class="row g-4 mb-5">
        @foreach($voyages as $voyage)
        <div class="col-md-4">
            <div class="card trip-card h-100 border-0">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="badge bg-light text-oncf-blue border" style="border-color: rgba(10,37,64,0.2) !important;">{{ $voyage->code_voyage }}</span>
                        <span class="text-muted small fw-bold"><i class="fas fa-bolt text-warning"></i> Rapide</span>
                    </div>
                    
                    <div class="position-relative ps-3 border-start border-2 border-primary ms-2 mb-3">
                        <div class="position-absolute top-0 start-0 translate-middle rounded-circle bg-primary" style="width: 10px; height: 10px;"></div>
                        <h5 class="fw-bold mb-0 text-oncf-blue">{{ $voyage->villeDepart }}</h5>
                        <div class="text-muted small py-2 ms-1"><i class="fas fa-long-arrow-alt-down"></i></div>
                        <h5 class="fw-bold mb-0 text-dark">{{ $voyage->villeDarrivee }}</h5>
                        <div class="position-absolute bottom-0 start-0 translate-middle rounded-circle bg-orange" style="width: 10px; height: 10px;"></div>
                    </div>
                    
                    <div class="bg-light rounded-3 p-3 mt-4 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small d-block mb-1">À partir de</span>
                            <span class="h4 fw-bold text-success mb-0">{{ $voyage->prixVoyage }} <small class="fs-6">MAD</small></span>
                        </div>
                        <form action="{{ route('cart.add') }}" method="POST" class="m-0">
                            @csrf
                            <input type="hidden" name="voyage_id" value="{{ $voyage->id }}">
                            <input type="hidden" name="qte" value="1">
                            <button type="submit" class="btn py-2 px-4 shadow-sm" style="background: var(--primary-blue); color: white; border-radius: 12px; font-weight: 500;">
                                Réserver
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection