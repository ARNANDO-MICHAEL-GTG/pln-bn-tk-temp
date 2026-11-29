@php
    $containerFooter = !empty($containerNav) ? $containerNav : 'container-fluid';
@endphp

<!-- Footer -->
<footer class="content-footer footer bg-footer-theme">
    <div class="{{ $containerFooter }}">
        <div class="footer-container d-flex align-items-center justify-content-center py-3">
            <div class="text-body text-center">
                © {{ date('Y') }} PLN Batubara Niaga.
                <span class="text-muted">All rights reserved.</span>
            </div>
        </div>
    </div>
</footer>
<!-- /Footer -->