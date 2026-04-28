{{-- Weight Loss Popup Styles --}}
<style>
    .popup-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .popup-overlay.show {
        opacity: 1;
        visibility: visible;
    }

    .popup-container {
        background: linear-gradient(135deg, #e8e8e8 0%, #d4d4d4 50%, #c0c0c0 100%);
        border-radius: 20px;
        position: relative;
        max-width: 550px;
        width: 95%;
        max-height: 90vh;
        overflow: hidden;
        transform: scale(0.5) rotate(10deg);
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex;
        flex-direction: column;
    }

    .popup-overlay.show .popup-container {
        transform: scale(1) rotate(0deg);
    }

    .popup-header {
        background: linear-gradient(135deg, #45A9B6, #45A9B6);
        color: white;
        padding: 18px 25px 12px;
        border-radius: 20px 20px 0 0;
        position: relative;
        overflow: hidden;
        flex-shrink: 0;
    }

    .popup-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        animation: shimmer 3s ease-in-out infinite;
    }

    @keyframes shimmer {

        0%,
        100% {
            transform: translateX(-100%) translateY(-100%);
        }

        50% {
            transform: translateX(0%) translateY(0%);
        }
    }

    .close-btn {
        position: absolute;
        top: 15px;
        right: 20px;
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: none;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        z-index: 10;
    }

    .close-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.1);
    }

    .main-title {
        font-size: 1.7rem;
        font-weight: 300;
        letter-spacing: 1px;
        margin: 0;
        line-height: 1;
    }

    .sub-title {
        font-size: 1.1rem;
        color: #e74c3c;
        font-weight: 600;
        margin: 6px 0 0;
    }

    .popup-body {
        padding: 15px 25px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .welcome-text {
        color: #2c3e50;
        font-size: 0.95rem;
        font-weight: 600;

        line-height: 1.2;
        text-align: center;
    }

    .description-text {
        color: #495057;
        font-size: 0.85rem;
        line-height: 1.3;

        text-align: center;
    }

    .highlight {
        color: #e74c3c;
        font-weight: 700;
    }

    .discount-cards {
        display: flex;
        gap: 15px;
        margin: 3px 0;
        flex-wrap: wrap;
        justify-content: center;
    }

    .discount-card {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white;
        padding: 6px 10px;
        border-radius: 12px;
        text-align: center;
        flex: 1;
        min-width: 130px;
        max-width: 177px;
        position: relative;
        overflow: hidden;
    }

    .discount-card::before {
        content: '';
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        background: linear-gradient(45deg, #ff6b6b, #ee5a52, #e74c3c);
        border-radius: 15px;
        z-index: -1;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .discount-card:hover::before {
        opacity: 1;
    }

    .discount-label {
        font-size: 0.8rem;
        font-weight: 500;

    }

    .discount-percent {
        font-size: 2.2rem;
        font-weight: 900;
        line-height: 1;
        margin: 5px 0;
    }

    .discount-save {
        font-size: 0.75rem;
        opacity: 0.9;

    }

    .promo-code {
        background: linear-gradient(135deg, #52BFC9);
        color: white;
        padding: 0px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
        margin-top: 6px;
        display: inline-block;
    }

    .trust-badges {
        background: linear-gradient(135deg, #52BFC9);
        color: white;
        padding: 12px 25px;
        text-align: center;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .main-cta-btn {
        background: linear-gradient(135deg, #27ae60, #2ecc71);
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 50px;
        font-size: 1rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        margin: 3px 0 8px;
        align-self: center;
    }

    .main-cta-btn:hover {
        transform: translateY(-3px);
    }

    .main-cta-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .main-cta-btn:hover::before {
        left: 100%;
    }

    .popup-footer {
        background: linear-gradient(135deg, #52BFC9);
        color: white;
        padding: 15px 25px;
        border-radius: 0 0 20px 20px;
        text-align: center;
    }

    .popup-footer-links {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        /* adds space between link and button */
    }

    .website-link1 {
        color: white;
        text-decoration: underline;
        font-size: .8rem;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .website-link {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        padding: 10px 20px;
        border-radius: 25px;
        text-decoration: none;
        display: inline-block;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        border: 1px solid;
    }

    .website-link:hover {
        background: rgba(255, 255, 255, 0.3);
        color: white;
        transform: scale(1.05);
        text-decoration: none;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .popup-container {
            margin: 10px;
            max-width: calc(100% - 20px);
            max-height: 88vh;
        }

        .main-title {
            font-size: 1.7rem;
            letter-spacing: 0.5px;
        }

        .sub-title {
            font-size: 1rem;
        }

        .discount-cards {
            gap: 10px;
            margin: 10px 0;
        }

        .discount-card {
            min-width: 110px;
            max-width: 140px;
            padding: 12px 10px;
        }

        .discount-percent {
            font-size: 1.8rem;
        }

        .discount-label {
            font-size: 0.75rem;
        }

        .promo-code {
            font-size: 0.7rem;
            padding: 5px 10px;
        }

        .main-cta-btn {
            font-size: 0.9rem;
            padding: 10px 25px;
        }

        .popup-header,
        .popup-body,
        .popup-footer {
            padding: 15px 20px;
        }

        .trust-badges {
            padding: 8px 20px;
            font-size: 0.8rem;
        }

        .welcome-text {
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .description-text {
            font-size: 0.8rem;
            margin-bottom: 8px;
        }
    }

    @media (max-width: 480px) {
        .popup-container {
            max-width: calc(100% - 15px);
            margin: 8px;
            max-height: 85vh;
        }

        .main-title {
            font-size: 1.4rem;
        }https://chatgpt.com/c/68a6a3f0-47e0-8330-8dde-e4f25ff989d1

        .sub-title {
            font-size: 0.9rem;
        }

        .discount-cards {
            flex-direction: column;
            gap: 8px;
            margin: 8px 0;
        }

        .discount-card {
            min-width: auto;
            max-width: none;
            padding: 10px 8px;
        }

        .discount-percent {
            font-size: 1.6rem;
        }

        .popup-header,
        .popup-body,
        .popup-footer {
            padding: 12px 15px;
        }

        .trust-badges {
            padding: 6px 15px;
            font-size: 0.75rem;
        }

        .main-cta-btn {
            font-size: 0.85rem;
            padding: 8px 20px;
        }

        .website-link {
            font-size: 0.75rem;
            padding: 6px 15px;
        }

        .welcome-text {
            font-size: 0.85rem;
            margin-bottom: 6px;
        }

        .description-text {
            font-size: 0.75rem;
            margin-bottom: 6px;
        }
    }

    @media (max-width: 360px) {
        .popup-container {
            max-height: 82vh;
        }

        .main-title {
            font-size: 1.2rem;
        }

        .sub-title {
            font-size: 0.8rem;
        }

        .discount-percent {
            font-size: 1.4rem;
        }

        .popup-header,
        .popup-body,
        .popup-footer {
            padding: 10px 12px;
        }
    }
</style>
{{-- Popup HTML --}}
<div class="popup-overlay" id="weightLossPopup">
    <div class="popup-container">
        <button class="close-btn" onclick="hideWeightLossPopup()">
            <i class="fas fa-times"></i>
        </button>

        <div class="popup-header">
            <h1 class="text-center main-title">Grand  Offer</h1>
            <h2 class="text-center sub-title">Save £30 Off Consultation on your First Order Today!</h2>
             <div class="welcome-text; font-size: 1rem text-center">
                Welcome to the UK's #1 Weight Loss Treatment Centre
        </div>
        </div>
        <div class="popup-body">

            {{--
            <p class="description-text">
                We're excited to announce the opening of our brand-new store, and we'd love to welcome you to visit us in person or online!
            </p>

            <p class="description-text">
                Discover safe, clinically approved weight loss treatments proven to help you lose from <span class="highlight">£10</span> up to <span class="highlight">22.5%</span> of your body weight (with lifestyle changes).
            </p> --}}

            <div class="discount-cards">
                <div class="discount-card">
                    <div class="discount-label">New patients</div>
                    <div class="discount-percent">£30</div>
                    <div class="discount-save">Off Consultation on your First Order </div>
                    <div class="promo-code">Use code:MWLCN30</div>
                </div>
                {{-- <div class="discount-card">
                    <div class="discount-label">Repeat patients</div>
                    <div class="discount-percent">£10</div>
                    <div class="discount-save">save</div>
                    <div class="promo-code">Use code: MWLCR10</div>
                </div> --}}
            </div>

            {{-- <button class="main-cta-btn" onclick="window.open('https://www.myweightlosscentre.co.uk/', '_blank')">
                <i class="fas fa-weight-hanging me-2"></i>
                Begin Weight Loss Journey
            </button> --}}
        </div>

        <div class="trust-badges">
            <div>Trusted by hundreds of thousands across the UK</div>
            {{-- <a href="https://www.myweightlosscentre.co.uk/" target="_blank" class="website-link1">
                <i class="fas fa-globe me-2"></i>
            www.myweightlosscentre.co.uk
            </a> --}}
            {{-- <div style="margin-top: 4px; font-size: 0.8rem; opacity: 0.9;">
                Choose rapid delivery or in-pharmacy collection
            </div> --}}
        </div>

        <div class="popup-footer">
            <div class="popup-footer-links">

                <a href="{{ route('consultation.index', ['main_category' => 'online-clinic', 'sub_category' => 'wellbeing-health', 'child_category' => 'weight-loss']) }}" target="_blank" class="website-link">
                    {{-- <i class="fas fa-globe me-2"></i> --}}
                    Begin Weight Loss Journey
                </a>
            </div>
        </div>

    </div>
</div>
<script>
    let weightLossPopupTimer;
    let hasShownWeightLossPopup = false;

    const POPUP_STORAGE_KEY = 'weightLossPopupClosedAt';
    const POPUP_DELAY_MS = 3000;
    const POPUP_INTERVAL_MS = 60000; // 1 minute

    function showWeightLossPopup() {
        const overlay = document.getElementById('weightLossPopup');
        if (overlay) {
            overlay.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    }

    function hideWeightLossPopup() {
        const overlay = document.getElementById('weightLossPopup');
        if (overlay) {
            overlay.classList.remove('show');
            document.body.style.overflow = 'auto';
        }

        // Save the close timestamp in localStorage
        localStorage.setItem(POPUP_STORAGE_KEY, Date.now().toString());
    }

    function canShowPopup() {
        const lastClosed = localStorage.getItem(POPUP_STORAGE_KEY);
        if (!lastClosed) return true;

        const timeSinceClose = Date.now() - parseInt(lastClosed, 10);
        return timeSinceClose >= POPUP_INTERVAL_MS;
    }

    function startWeightLossPopupTimer() {
        weightLossPopupTimer = setInterval(() => {
            if (canShowPopup()) {
                showWeightLossPopup();
            }
        }, POPUP_INTERVAL_MS);
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (!hasShownWeightLossPopup && canShowPopup()) {
            setTimeout(() => {
                showWeightLossPopup();
                hasShownWeightLossPopup = true;
            }, POPUP_DELAY_MS);
        }

        startWeightLossPopupTimer();
    });

    document.getElementById('weightLossPopup')?.addEventListener('click', function (e) {
        if (e.target === this) {
            hideWeightLossPopup();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            hideWeightLossPopup();
        }
    });

    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible') {
            clearInterval(weightLossPopupTimer);
            startWeightLossPopupTimer();
        } else {
            clearInterval(weightLossPopupTimer);
        }
    });

    window.addEventListener('beforeunload', function () {
        clearInterval(weightLossPopupTimer);
    });

    document.addEventListener('turbo:before-cache', function () {
        hideWeightLossPopup();
        clearInterval(weightLossPopupTimer);
    });

    document.addEventListener('turbo:load', function () {
        if (!hasShownWeightLossPopup && canShowPopup()) {
            setTimeout(() => {
                showWeightLossPopup();
                hasShownWeightLossPopup = true;
            }, POPUP_DELAY_MS);
        }
        startWeightLossPopupTimer();
    });
</script>
