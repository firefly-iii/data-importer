<div class="form-group row mb-3">
    <label for="importable_file" class="col-sm-4 col-form-label">{!! __('ui.importable_file_b9895e') !!}</label>
    <div class="col-sm-8">
        <input type="file"
               class="form-control
                                           @if($errors->has('importable_file')) is-invalid @endif"
               id="importable_file" name="importable_file"
               placeholder="{!! __('ui.importable_file_b9895e') !!}"
               accept=".xml,.csv"/>
        @if($errors->has('importable_file'))
            <div class="invalid-feedback">
                {{ $errors->first('importable_file') }}
            </div>
        @endif
    </div>
</div>
