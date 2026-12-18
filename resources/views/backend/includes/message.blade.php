{{-- Success Toast --}}
@if (session('success'))
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1055; top: 70px; right: 20px;">
        <div class="toast bg-success text-white border-0" id="successToast" role="alert" aria-live="assertive"
            aria-atomic="true">
            <div class="toast-header bg-success text-white">
                <i class="fa fa-check-circle mr-2"></i>
                <strong class="mr-auto">Success</strong>
                <button type="button" class="ml-2 mb-1 close text-white" data-dismiss="toast" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="toast-body">
                {{ session('success') }}
            </div>
        </div>
    </div>
@endif

{{-- Error Toast --}}
@if (session('error'))
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1055; top: 70px; right: 20px;">
        <div class="toast bg-danger text-white border-0" id="errorToast" role="alert" aria-live="assertive"
            aria-atomic="true">
            <div class="toast-header bg-danger text-white">
                <i class="fa fa-exclamation-circle mr-2"></i>
                <strong class="mr-auto">Error</strong>
                <button type="button" class="ml-2 mb-1 close text-white" data-dismiss="toast" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="toast-body">
                {{ session('error') }}
            </div>
        </div>
    </div>
@endif
