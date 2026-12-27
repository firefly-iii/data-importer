<div class="form-group row mb-3">
    <label for="config_file" class="col-sm-4 col-form-label">{!! __('ui.optional_configuration_file_b19a7c') !!}</label>
    <div class="col-sm-8">
        <input type="file" class="form-control @error('config_file') is-invalid @enderror" id="config_file" name="config_file"
               placeholder="{!! __('ui.configuration_file_0e02ce') !!}"
               accept=".json"/>
        @error('config_file')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror

    </div>
</div>
