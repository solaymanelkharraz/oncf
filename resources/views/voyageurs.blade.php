@extends('layouts.app')

@section('content')
<div class="hero-section" style="padding: 60px 0 80px 0; margin-bottom: -60px; min-height: 200px;">
    <div class="container position-relative z-index-1">
        <h2 class="display-5 fw-bold text-white mb-0" style="text-shadow: 0 4px 15px rgba(0,0,0,0.5);">Paiement & Sécurisation</h2>
    </div>
</div>

<div class="container position-relative mb-5" style="z-index: 20;">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                <div class="text-center mb-5">
                    <h3 class="fw-bold text-oncf-blue mb-2"><i class="fas fa-lock text-success me-2"></i>Finalisation de commande</h3>
                    <p class="text-muted">Veuillez renseigner les informations des voyageurs et vos coordonnées de paiement.</p>
                </div>
                
                <div class="step-indicator mb-5 d-flex justify-content-center align-items-center gap-2 gap-md-3">
                    <div id="step-1-pill" class="badge bg-oncf-blue px-3 px-md-4 py-2 rounded-pill shadow-sm fs-6"><i class="fas fa-user-friends me-2"></i>1. Passagers</div>
                    <div style="height: 3px; width: 40px; background: #E2E8F0; border-radius: 5px;"></div>
                    <div id="step-2-pill" class="badge text-muted px-3 px-md-4 py-2 rounded-pill fs-6" style="background: #E2E8F0;"><i class="fas fa-credit-card me-2"></i>2. Paiement</div>
                </div>

                <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
                    @csrf
                    
                    <!-- ========== ÉTAPE 1: PASSAGERS ========== -->
                    <div id="step-1" style="animation: slideDown 0.5s ease;">
                        @foreach(session('cart') as $id => $details)
                            <div class="card border-0 mb-4" style="background: rgba(10,37,64,0.02); border-radius: 16px;">
                                <div class="card-header bg-transparent border-0 pt-4 pb-0 px-4">
                                    <h6 class="fw-bold text-dark mb-0 d-flex align-items-center">
                                        <span class="badge bg-oncf-blue me-3 px-3 py-2 rounded-pill">{{ $details['qte'] }} Billet(s)</span>
                                        {{ $details['villeDepart'] }} <i class="fas fa-long-arrow-alt-right text-orange mx-2"></i> {{ $details['villeDarrivee'] }} 
                                    </h6>
                                    <hr style="opacity: 0.1;">
                                </div>
                                <div class="card-body p-4 pt-1">
                                    @for($i = 1; $i <= $details['qte']; $i++)
                                        <div class="bg-white p-4 mb-4 rounded-4 shadow-sm position-relative overflow-hidden">
                                            <div class="position-absolute top-0 start-0 h-100" style="width: 4px; background: var(--accent-orange);"></div>
                                            <h6 class="fw-bold text-oncf-blue mb-3 ms-2"><i class="fas fa-user-circle fs-5 me-2 text-muted"></i>Passager #{{ $i }}</h6>
                                            <div class="row g-4 ms-1">
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-bold text-muted text-uppercase">Nom</label>
                                                    <input type="text" name="passagers[{{ $id }}][{{ $i }}][nom]" class="form-control" placeholder="Ex: Elkharraz" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-bold text-muted text-uppercase">Prénom</label>
                                                    <input type="text" name="passagers[{{ $id }}][{{ $i }}][prenom]" class="form-control" placeholder="Ex: Soulayman" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-bold text-muted text-uppercase">CIN / Passeport</label>
                                                    <input type="text" name="passagers[{{ $id }}][{{ $i }}][cin]" class="form-control" placeholder="Ex: K123456" required>
                                                </div>
                                            </div>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        @endforeach

                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-5 pt-4 border-top">
                            <a href="{{ route('cart.show') }}" class="btn btn-outline-secondary rounded-pill px-4 py-3 fw-bold mb-3 mb-md-0 w-100 w-md-auto">
                                <i class="fas fa-arrow-left me-2"></i>Retour au panier
                            </a>
                            <button type="button" onclick="nextStep()" class="btn btn-oncf btn-lg rounded-pill px-5 py-3 shadow w-100 w-md-auto">
                                CONTINUER VERS LE PAIEMENT <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- ========== ÉTAPE 2: PAIEMENT ========== -->
                    <div id="step-2" style="display: none; animation: slideDown 0.5s ease;">
                        <h5 class="fw-bold text-oncf-blue mb-4 border-bottom pb-2">Informations de carte bancaire</h5>
                        <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border border-1 border-light w-100 mb-5">
                            <div class="row align-items-center mb-5">
                                <div class="col-md-6">
                                    <p class="mb-0 text-muted">Cartes acceptées</p>
                                    <div class="d-flex gap-2 text-primary fs-3 mt-1">
                                        <i class="fab fa-cc-visa"></i>
                                        <i class="fab fa-cc-mastercard"></i>
                                    </div>
                                </div>
                                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill border border-success"><i class="fas fa-shield-alt me-1"></i> Transaction cryptée 256-bit SSL</span>
                                </div>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Titulaire de la carte</label>
                                    <input type="text" class="form-control form-control-lg bg-light" placeholder="Nom tel qu'il apparaît sur la carte" required>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Numéro de carte</label>
                                    <div class="position-relative">
                                        <input type="text" class="form-control form-control-lg bg-light" placeholder="0000 0000 0000 0000" maxlength="19" required>
                                        <i class="fas fa-credit-card position-absolute top-50 end-0 translate-middle-y me-3 text-muted"></i>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Date d'expiration</label>
                                    <input type="text" class="form-control form-control-lg bg-light" placeholder="MM/AA" maxlength="5" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted text-uppercase">CVV</label>
                                    <div class="position-relative">
                                        <input type="text" class="form-control form-control-lg bg-light" placeholder="123" maxlength="3" required>
                                        <i class="fas fa-info-circle position-absolute top-50 end-0 translate-middle-y me-3 text-muted" title="Les 3 chiffres au dos de votre carte."></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 pt-4 border-top">
                            <button type="button" onclick="prevStep()" class="btn btn-outline-secondary rounded-pill px-4 py-3 fw-bold mb-3 mb-md-0 w-100 w-md-auto">
                                <i class="fas fa-arrow-left me-2"></i>Modifier passagers
                            </button>
                            <div class="d-flex flex-column flex-md-row align-items-center gap-4 w-100 w-md-auto">
                                <div class="text-center text-md-end">
                                    <p class="mb-0 text-muted small text-uppercase fw-bold">Total à payer</p>
                                    <h3 class="fw-bold text-success mb-0">
                                        {{ collect(session('cart'))->sum(fn($item) => $item['prix'] * $item['qte']) }} <span class="fs-5 text-muted">MAD</span>
                                    </h3>
                                </div>
                                <button type="submit" class="btn btn-oncf btn-lg rounded-pill px-5 py-3 shadow w-100 w-md-auto" onclick="submitForm(this)">
                                    PAYER MAINTENANT <i class="fas fa-lock ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

<script>
    function nextStep() {
        const step1Inputs = document.getElementById('step-1').querySelectorAll('input[required]');
        let isValid = true;
        
        // Custom validity check to trigger native browser tooltips for step 1
        for (let input of step1Inputs) {
            if (!input.checkValidity()) {
                isValid = false;
                input.reportValidity();
                break; // Stop at first invalid input
            }
        }

        if (isValid) {
            document.getElementById('step-1').style.display = 'none';
            document.getElementById('step-2').style.display = 'block';
            
            let p1 = document.getElementById('step-1-pill');
            p1.classList.remove('bg-oncf-blue', 'text-white', 'shadow-sm');
            p1.classList.add('text-muted');
            p1.style.background = '#E2E8F0';
            
            let p2 = document.getElementById('step-2-pill');
            p2.classList.remove('text-muted');
            p2.classList.add('bg-oncf-blue', 'text-white', 'shadow-sm');
            p2.style.background = '';
            
            window.scrollTo(0, 0);
        }
    }

    function prevStep() {
        document.getElementById('step-2').style.display = 'none';
        document.getElementById('step-1').style.display = 'block';
        
        let p2 = document.getElementById('step-2-pill');
        p2.classList.remove('bg-oncf-blue', 'text-white', 'shadow-sm');
        p2.classList.add('text-muted');
        p2.style.background = '#E2E8F0';
        
        let p1 = document.getElementById('step-1-pill');
        p1.classList.remove('text-muted');
        p1.classList.add('bg-oncf-blue', 'text-white', 'shadow-sm');
        p1.style.background = '';
    }

    function submitForm(btn) {
        const form = document.getElementById('checkoutForm');
        // Validate step 2 inputs before faking button loader
        if (form.checkValidity()) {
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Traitement...';
            btn.style.opacity = '0.8';
        }
    }
</script>
            </div>
        </div>
    </div>
</div>
@endsection