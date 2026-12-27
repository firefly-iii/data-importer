@if(0 === count($applicationAccounts['assets']) && 0 === count($applicationAccounts['liabilities']) && $flow === 'file')
    <div class="row mt-3">
        <div class="col-lg-10 offset-lg-1">
            <div class="card">
                <div class="card-header">
                    {!! __('ui.error_c854b5') !!}
                </div>
                <div class="card-body">
                    <p>{!! __('ui.it_looks_like_you_have_no_firefly_iii_asset_accoun_767090') !!}</p>
                    <p>{!! __('ui.please_go_to_your_firefly_iii_installation_and_cre_269089') !!}</p>
                </div>
            </div>
        </div>
    </div>
@endif
