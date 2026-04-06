@extends('layouts.app')

@section('content')
<div class="container py-5" style="margin-top: 50px;">
    <div class="text-center mb-5 no-print" style="animation: slideDown 0.8s ease;">
        <div class="d-inline-flex align-items-center justify-content-center bg-success text-white rounded-circle shadow-sm mb-4" style="width: 80px; height: 80px;">
            <i class="fas fa-check fs-2"></i>
        </div>
        <h1 class="display-5 fw-bold text-dark mb-3">Paiement Accepté !</h1>
        <p class="lead text-muted mb-4">Merci pour votre réservation. Votre voyage commence ici.</p>
        <button onclick="window.print()" class="btn py-3 px-4 shadow-sm fw-bold rounded-pill" style="background: var(--primary-blue); color: white; transition: all 0.3s;">
            <i class="fas fa-print me-2"></i>Imprimer mes billets
        </button>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card ticket-container border-0 mb-5">
                <div class="card-header p-0 border-0 overflow-hidden" style="border-radius: 20px 20px 0 0;">
                    <div class="px-4 py-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, var(--primary-blue), #1a365d); color: white;">
                        <div>
                            <span class="badge bg-white text-oncf-blue mb-2 px-3 py-1 rounded-pill fw-bold"><i class="fas fa-ticket-alt me-1"></i> Billet Électronique</span>
                            <h4 class="mb-0 fw-bold font-outfit" style="letter-spacing: 1px;">RÉCAPITULATIF DE RÉSERVATION</h4>
                        </div>
                        <div class="text-end">
                            <div class="display-6 fw-bold mb-0">#000{{ $commande->id }}</div>
                            <small style="opacity: 0.8;">N° de Commande</small>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-0 bg-white position-relative">
                    <!-- Ticket Cutout Effect -->
                    <div class="position-absolute top-0 start-0 translate-middle rounded-circle bg-light" style="width: 40px; height: 40px; z-index: 10;"></div>
                    <div class="position-absolute top-0 start-100 translate-middle rounded-circle bg-light" style="width: 40px; height: 40px; z-index: 10;"></div>
                    <div class="w-100 border-top position-absolute top-0" style="border-top: 2px dashed #E2E8F0 !important;"></div>
                    
                    <div class="p-4 p-md-5">
                        <div class="row mb-5">
                            <div class="col-sm-6 mb-4 mb-sm-0">
                                <p class="text-muted small text-uppercase fw-bold mb-1">Passager Principal</p>
                                <h5 class="fw-bold text-dark mb-0"><i class="fas fa-user-check text-success me-2"></i>{{ $commande->client->name }}</h5>
                            </div>
                            <div class="col-sm-6 text-sm-end">
                                <p class="text-muted small text-uppercase fw-bold mb-1">Date d'émission</p>
                                <h5 class="fw-bold text-dark mb-0">{{ \Carbon\Carbon::parse($commande->date_comm)->format('d/m/Y H:i') }}</h5>
                            </div>
                        </div>

                        <h6 class="fw-bold text-muted text-uppercase mb-3 px-3 py-2 bg-light rounded-3 d-inline-block">Détails des trajets</h6>
                        
                        @foreach($commande->voyages as $voyage)
                        <div class="p-4 border rounded-4 mb-3 position-relative" style="background: rgba(248,249,250,0.5);">
                            <div class="row align-items-center">
                                <div class="col-md-7 border-md-end">
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="bg-orange text-white rounded-3 px-3 py-2 fw-bold me-3 shadow-sm">{{ $voyage->code_voyage }}</div>
                                        <h5 class="mb-0 fw-bold text-oncf-blue fs-4">{{ $voyage->villeDepart }} <i class="fas fa-long-arrow-alt-right text-muted mx-2"></i> {{ $voyage->villeDarrivee }}</h5>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted small text-uppercase mb-1">Départ</p>
                                            <h5 class="fw-bold text-dark">{{ $voyage->heureDepart }}</h5>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-muted small text-uppercase mb-1">Arrivée</p>
                                            <h5 class="fw-bold text-dark">{{ $voyage->heureDarrivee }}</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5 text-md-center mt-4 mt-md-0 pt-3 pt-md-0 border-top border-md-top-0 d-flex flex-column justify-content-center h-100">
                                    <div class="h5 fw-bold text-muted mb-2">{{ $voyage->pivot->qte }} Billet(s)</div>
                                    <div class="display-6 fw-bold text-success">{{ $voyage->prixVoyage * $voyage->pivot->qte }} <span class="fs-5 text-muted">MAD</span></div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <div class="card-footer bg-light p-4 p-md-5 text-center border-0" style="border-radius: 0 0 20px 20px;">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=CMD-{{ $commande->id }}-{{ $commande->client->name }}&color=0A2540" alt="QR Code" class="mb-4 rounded-3 p-2 bg-white shadow-sm" style="width: 120px;">
                    <p class="mb-0 text-muted fw-bold"><i class="fas fa-info-circle text-orange me-2"></i>Veuillez vous présenter 30 minutes avant le départ du train Al Boraq muni de ce billet.</p>
                </div>
            </div>
            
            <div class="text-center mt-5 no-print">
                <a href="{{ route('welcome') }}" class="text-decoration-none fw-bold" style="color: var(--primary-blue);"><i class="fas fa-home me-2"></i>Retour à l'accueil</a>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        body { background: white !important; }
        .no-print, .navbar, footer { display: none !important; }
        .ticket-container { box-shadow: none !important; border: 2px solid #333 !important; }
        .ticket-container .card-header { background: #333 !important; color: white !important; -webkit-print-color-adjust: exact; }
    }
</style>
@endsection