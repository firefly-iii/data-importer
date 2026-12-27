<div class="row mt-3">
    <div class="col-lg-10 offset-lg-1">
        <div class="card">
            <div class="card-header">
                {!! __('ui.other_options_e1a3d5') !!}
            </div>
            <div class="card-body">

                <h4>{!! __('ui.other_options_e1a3d5') !!}</h4>
                <div class="form-group row mb-3">
                    <div class="col-sm-3">{!! __('ui.skip_form_304b69') !!}</div>
                    <div class="col-sm-9">
                        <div class="form-check">
                            <input class="form-check-input"
                                   @if($configuration->isSkipForm()) checked @endif
                                   type="checkbox"
                                   id="skip_form" name="skip_form" value="1" aria-describedby="skipHelp">
                            <label class="form-check-label" for="skip_form">
                                {!! __('ui.yes_93cba0') !!}
                            </label>
                            <small id="skipHelp" class="form-text text-muted">
                                <br>{!! __('ui.skip_the_options_the_next_time_you_import_and_go_s_433a22') !!}
                            </small>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
