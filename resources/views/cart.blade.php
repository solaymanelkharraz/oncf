@extends('layouts.app')

@section('content')
<div class="hero-section" style="padding: 60px 0 80px 0; margin-bottom: -60px; min-height: 200px;">
    <div class="container position-relative z-index-1">
        <h2 class="display-5 fw-bold text-white mb-0" style="text-shadow: 0 4px 15px rgba(0,0,0,0.5);">Mon Panier</h2>
    </div>
</div>

<div class="container position-relative mb-5" style="z-index: 20;">
    <div class="d-flex justify-content-between align-items-center mb-4 px-2">
        <h3 class="fw-bold text-dark mb-0"><i class="fas fa-shopping-basket text-orange me-2"></i>Récapitulatif</h3>
        <span class="badge bg-oncf-blue px-3 py-2 rounded-pill fs-6 shadow-sm">{{ count(session('cart', [])) }} Trajet(s)</span>
    </div>

    @if(session('cart') && count(session('cart')) > 0)
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background: rgba(10,37,64,0.03);">
                        <tr class="text-muted small text-uppercase" style="letter-spacing: 0.5px;">
                            <th class="ps-4 py-3">Détails du Voyage</th>
                            <th class="py-3">Prix Unit.</th>
                            <th class="py-3">Quantité</th>
                            <th class="py-3">Sous-total</th>
                            <th class="text-end pe-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0 @endphp
                        @foreach(session('cart') as $id => $details)
                            @php $total += $details['prix'] * $details['qte'] @endphp
                            <tr>
                                <td class="ps-4 py-4">
                                    <div class="fw-bold text-oncf-blue fs-5 mb-1">{{ $details['villeDepart'] }} <i class="fas fa-long-arrow-alt-right text-muted mx-1"></i> {{ $details['villeDarrivee'] }}</div>
                                    <div class="small fw-bold text-muted"><i class="fas fa-train text-orange me-1"></i> Train: {{ $details['code_voyage'] }}</div>
                                </td>
                                <td class="fw-bold fs-5">{{ $details['prix'] }} <small class="text-muted fs-6">MAD</small></td>
                                <td class="py-4">
                                    <form action="{{ route('cart.update') }}" method="POST" class="d-flex align-items-center" style="max-width: 140px;">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        <input type="number" name="qte" value="{{ $details['qte'] }}" min="1" class="form-control text-center fw-bold me-2" style="border-radius: 10px; background: #f8f9fa;">
                                        <button class="btn btn-outline-primary" style="border-radius: 10px;"><i class="fas fa-sync-alt"></i></button>
                                    </form>
                                </td>
                                <td class="py-4">
                                    <span class="fs-5 fw-bold text-success">{{ $details['prix'] * $details['qte'] }} <small class="text-muted fs-6">MAD</small></span>
                                </td>
                                <td class="text-end pe-4 py-4">
                                    <form action="{{ route('cart.remove') }}" method="POST">
                                        @csrf @method('DELETE')
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        <button class="btn btn-light text-danger shadow-sm" style="border-radius: 10px; width: 40px; height: 40px;"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white p-4 p-md-5 border-0 text-end" style="border-top: 2px dashed #E2E8F0 !important;">
                <p class="text-muted mb-1 text-uppercase fw-bold small">Total à régler</p>
                <h2 class="fw-bold text-oncf-blue mb-0" style="font-size: 2.5rem;">{{ $total }} <span class="fs-4 text-muted">MAD</span></h2>
            </div>
        </div>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 gap-3">
            <a href="{{ route('welcome') }}" class="btn btn-outline-secondary rounded-pill px-4 py-3 fw-bold w-100 w-md-auto">
                <i class="fas fa-chevron-left me-2"></i>Continuer mes achats
            </a>
            <a href="{{ route('checkout.info') }}" class="btn btn-oncf btn-lg rounded-pill px-5 py-3 shadow w-100 w-md-auto">
                VALIDER LE PANIER <i class="fas fa-check-circle ms-2"></i>
            </a>
        </div>
    @else
        <div class="text-center py-5 bg-white rounded-4 shadow-sm border-0" style="min-height: 400px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-4" style="width: 120px; height: 120px;">
                <i class="fas fa-shopping-basket text-muted" style="font-size: 3rem;"></i>
            </div>
            <h3 class="fw-bold text-dark mb-2">Votre panier est vide</h3>
            <p class="text-muted mb-4">Vous n'avez pas encore sélectionné de billets pour votre voyage.</p>
            <a href="{{ route('welcome') }}" class="btn btn-oncf rounded-pill px-5 py-3 shadow-sm">Découvrir nos offres</a>
        </div>
    @endif
</div>
@endsection