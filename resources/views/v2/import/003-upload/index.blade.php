@extends('layout.v2')
@section('content')
    <div class="container">
        <div class="row mt-3">
            <div class="col-lg-10 offset-lg-1">
                <h1>{{ $mainTitle }}</h1>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-lg-10 offset-lg-1">
                <div class="card">
                    <div class="card-header">
                        {{ $subTitle }}
                    </div>
                    <div class="card-body">
                        @if('file' === $flow)
                            <p>
                                {!! __('ui.the_first_step_of_your_data_import_is_that_you_upl_cb8ef9') !!}
                            </p>
                        @endif
                        @if('file' !== $flow)
                            <p>
                            {!! __('ui.the_first_optional_step_of_your_data_import_is_tha_542323') !!}
                            {!! __('ui.from_a_previous_run_if_this_is_the_first_time_ever_25631e') !!}
                            you can skip this step. In a next step, you will be offered a configuration file that you can use here to make it easier for yourself.
                            </p>
                        @endif
                        <p>
                            {!! __('ui.use_the_form_elements_below_to_upload_your_data_432578') !!}
                            {!! __('ui.if_you_need_support_aca19b') !!} <a target="_blank"
                                                    href="https://docs.firefly-iii.org/how-to/">{!! __('ui.check_out_the_documentation_ea9d84') !!}</a>.
                        </p>
                        <p>
                            A configuration file is entirely <strong>optional</strong>. You can use it to pre-configure
                            the import options. In a later stage you may even use it for automation.
                            {!! __('ui.it_will_be_generated_for_you_by_the_data_importer__aa8118') !!}
                        </p>
                        @if('simplefin' === $flow)
                        <p>
                            If your configuration already contains an encrypted SimpleFIN access URL, you do not need to fill in the "SimpleFIN token" field. If you are unsure,
                            using the SimpleFIN token field will overrule whatever (if any) access URL is in your configuration file.
                        </p>
                        <p>
                            <strong>Demo Mode:</strong> You can use demo mode to test the import process with sample data before connecting your real financial accounts.
                            Simply check the "Use demo mode" option below.
                        </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-lg-10 offset-lg-1">
                <div class="card">
                    <div class="card-header">
                        {!! __('ui.form_d359c6') !!}
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('new-import.post', [$flow]) }}" accept-charset="UTF-8" id="store"
                              enctype="multipart/form-data">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}"/>

                            <!-- SimpleFIN options -->
                            @if('simplefin' === $flow)
                                @include('import.003-upload.partials.simplefin')
                            @endif

                            <!-- Importable FILE -->
                            @if('file' === $flow)
                                @include('import.003-upload.partials.file')
                            @endif

                            <!-- Configuration file (for all flows)  -->
                            @include('import.003-upload.partials.config')

                            <!-- Pre-made configuration file(s) -->
                            @include('import.003-upload.partials.premade-config')

                            <div class="row">
                                <div class="col-lg-12">
                                    <button type="submit" class="float-end btn btn-primary">{!! __('ui.next_rarr_d00582') !!}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card mt-3">
                    <div class="card-body">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('index') }}" class="btn btn-secondary"><span class="fas fa-arrow-left"></span> {!! __('ui.go_back_to_the_index_c0775a') !!}</a>
                            <a href="{{ route('flush') }}" class="btn btn-danger text-white"><span class="fas fa-redo-alt"></span>
                                {!! __('ui.start_over_entirely_c74cee') !!}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
