@if(count($list) > 0)
    <div class="form-group row mb-3">
        <label for="config_file" class="col-sm-4 col-form-label">{!! __('ui.pre_made_configuration_file_ab4366') !!}</label>
        <div class="col-sm-8">
            <select class="form-control" name="existing_config">
                <option value="" label="{!! __('ui.upload_or_manual_config_22d70a') !!}">{!! __('ui.upload_or_manual_config_22d70a') !!}
                </option>
                @foreach($list as $file)
                    <option value="{{ $file }}" label="{{ $file }}">{{ $file }}</option>
                @endforeach
            </select>
        </div>
    </div>
@endif
