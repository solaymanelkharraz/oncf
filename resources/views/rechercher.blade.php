@extends('layouts.app')

@section('content')
<div class="hero-section" style="padding: 60px 0 100px 0; margin-bottom: -60px; min-height: 250px;">
    <div class="container position-relative z-index-1">
        @if(isset($vd) && isset($va))
            <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill fw-bold">RÉSULTATS DE RECHERCHE</span>
            <h2 class="display-5 fw-bold text-white mb-0" style="text-shadow: 0 4px 15px rgba(0,0,0,0.5);">
                {{ $vd }} 
                <i class="fas fa-arrow-right mx-3 text-orange"></i> 
                {{ $va }}
            </h2>
        @else
            <h2 class="display-5 fw-bold text-white mb-0" style="text-shadow: 0 4px 15px rgba(0,0,0,0.5);">Rechercher un trajet</h2>
        @endif
    </div>
</div>

<div class="container position-relative mb-5" style="z-index: 20;">
    <div class="card search-card border-0 p-4 mb-5">
        <form action="{{ route('voyage.search') }}" method="GET" class="row g-4 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fas fa-map-marker-alt text-oncf-blue me-2"></i> Ville de départ</label>
                <select name="ville_depart" class="form-select form-select-lg" required>
                    <option value="" disabled {{ !isset($vd) ? 'selected' : '' }}>Choisir...</option>
                    @foreach($villesDepart as $ville)
                        <option value="{{ $ville }}" {{ (isset($vd) && $vd == $ville) ? 'selected' : '' }}>
                            {{ $ville }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label fw-bold small text-uppercase text-muted"><i class="fas fa-map-pin text-orange me-2"></i> Ville d'arrivée</label>
                <select name="ville_arrivee" class="form-select form-select-lg" required>
                    <option value="" disabled {{ !isset($va) ? 'selected' : '' }}>Choisir...</option>
                    @foreach($villesArrivee as $ville)
                        <option value="{{ $ville }}" {{ (isset($va) && $va == $ville) ? 'selected' : '' }}>
                            {{ $ville }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-oncf btn-lg w-100 py-3 shadow">
                    <i class="fas fa-search me-2"></i>GO
                </button>
            </div>
        </form>
    </div>

    @if(isset($voyages))
        <h4 class="fw-bold mb-4 text-oncf-blue ms-2">Horaires disponibles</h4>
        <div class="bg-white rounded-4 shadow-sm overflow-hidden" style="border: 1px solid rgba(0,0,0,0.05);">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: rgba(10,37,64,0.03);">
                    <tr class="text-muted small text-uppercase" style="letter-spacing: 0.5px;">
                        <th class="ps-4 py-3">Train</th>
                        <th class="py-3">Horaires</th>
                        <th class="py-3">Trajet</th>
                        <th class="py-3">Prix Unitaire</th>
                        <th class="py-3" style="width: 120px;">Quantité</th>
                        <th class="pe-4 text-end py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($voyages as $voyage)
                        <tr style="transition: all 0.2s;">
                            <td class="ps-4 py-4">
                                <span class="badge bg-light text-oncf-blue border fw-bold px-3 py-2" style="border-color: rgba(10,37,64,0.2) !important;">
                                    <i class="fas fa-train me-1"></i> {{ $voyage->code_voyage }}
                                </span>
                            </td>
                            <td class="py-4">
                                <div class="fw-bold text-dark fs-5">{{ $voyage->heureDepart }}</div>
                                <div class="text-muted small fw-bold"><span class="text-orange">Arrivée:</span> {{ $voyage->heureDarrivee }}</div>
                            </td>
                            <td class="py-4">
                                <div class="small fw-bold text-oncf-blue">{{ $voyage->villeDepart }}<br>
                                <i class="fas fa-long-arrow-alt-down text-muted my-1"></i><br>
                                {{ $voyage->villeDarrivee }}</div>
                            </td>
                            <td class="py-4">
                                <span class="fs-5 fw-bold text-success">{{ $voyage->prixVoyage }}<small class="fs-6 text-muted ms-1">MAD</small></span>
                            </td>
                            <td class="py-4" colspan="2">
                                <form action="{{ route('cart.add') }}" method="POST" class="d-flex justify-content-end align-items-center pe-3">
                                    @csrf
                                    <input type="hidden" name="voyage_id" value="{{ $voyage->id }}">
                                    <input type="number" name="qte" value="1" min="1" 
                                           class="form-control text-center py-2 me-3" 
                                           style="width: 70px; border-radius: 10px; font-weight: bold; background: #f8f9fa;">
                                    <button type="submit" class="btn btn-oncf shadow-sm px-4 py-2" style="border-radius: 12px; font-size: 0.9rem;">
                                        RÉSERVER <i class="fas fa-plus ms-1"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="mx-auto bg-light rounded-circle d-flex align-items-center justify-content-center mb-4" style="width: 100px; height: 100px;">
                                    <i class="fas fa-train-slash text-muted" style="font-size: 2.5rem;"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-2">Aucun voyage trouvé</h5>
                                <p class="text-muted">Il n'y a pas de trajets pour cette ligne aujourd'hui.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection