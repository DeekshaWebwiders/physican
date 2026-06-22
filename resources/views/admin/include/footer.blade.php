<footer class="d-footer">
    <div class="row align-items-center justify-content-between">
        <div class="col-auto">
            <p class="mb-0">
                © {{ now()->year }} {{ config('app.name') }}. All Rights Reserved.
            </p>
        </div>

        <div class="col-auto">
            <p class="mb-0">
                Made by
                <span class="text-primary-600">
                    {{ config('app.name') }}
                </span>
            </p>
        </div>
    </div>
</footer>