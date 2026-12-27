@extends('layout.v2')
@section('content')
    <div class="container" x-data="index">
        <div class="row mt-3">
            <div class="col-lg-10 offset-lg-1">
                <h1>Firefly III Data Importer,
                    @if(str_starts_with($version, 'develop'))
                        {{ $version }}
                    @else
                        v{{ $version }}
                    @endif
                </h1>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-lg-10 offset-lg-1">
                <div class="card">
                    <div class="card-header">
                        Firefly III Data Importer,
                        @if(str_starts_with($version, 'develop'))
                            {{ $version }}
                        @else
                            v{{ $version }}
                        @endif
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            {!! __('ui.welcome_this_tool_will_help_you_import_data_into_f_ad046b') !!}
                            the <a href="https://docs.firefly-iii.org/" target="_blank">{!! __('ui.documentation_558762') !!}</a>. {!! __('ui.any_links_you_c7af03') !!}
                            see to {!! __('ui.the_documentation_c9f604') !!} will open in a <em>new</em> {!! __('ui.window_or_tab_5b47df') !!}
                            {!! __('ui.to_import_data_you_need_to_authenticate_with_firef_277153') !!}
                            data sources this importer supports.
                        </p>
                        @if($pat)
                            <p id="firefly_expl">
                                {!! __('ui.you_re_using_a_personal_access_token_to_b3c4d3') !!} <span class="text-info">{!! __('ui.authenticate_4dcaf5') !!}</span> to
                                Firefly III.
                            </p>
                        @endif
                        @if($clientIdWithURL)
                            <p id="firefly_expl">
                                {!! __('ui.you_re_using_a_fixed_client_id_and_a_fixed_firefly_b8ca8f') !!} <span class="text-info">{!! __('ui.authenticate_4dcaf5') !!}</span>
                                {!! __('ui.to_firefly_iii_788238') !!}
                            </p>
                        @endif
                        @if($URLonly)
                            <p id="firefly_expl">
                                {!! __('ui.you_re_using_a_client_id_and_a_fixed_firefly_iii_u_b0000e') !!} <span
                                    class="text-info">{!! __('ui.authenticate_4dcaf5') !!}</span> {!! __('ui.to_firefly_iii_788238') !!}
                            </p>
                        @endif
                        @if($flexible)
                            <p id="firefly_expl">
                                {!! __('ui.you_re_using_a_self_submitted_client_id_and_firefl_7c8f52') !!} <span class="text-info">{!! __('ui.authenticate_4dcaf5') !!}</span>
                                {!! __('ui.to_firefly_iii_788238') !!}
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row" style="margin-top:1em;" x-show="pageProperties.connectionError">
            <div class="col-lg-10 offset-lg-1">
                <div class="card">
                    <div class="card-header">
                        {!! __('ui.configuration_or_connection_error_36d1f2') !!}
                    </div>
                    <div class="card-body">
                        <p>{!! __('ui.the_importer_could_not_connect_to_firefly_iii_plea_a10faf') !!}
                            out the <a href="https://docs.firefly-iii.org/references/faq/data-importer/general/"
                                       target="_blank">{!! __('ui.documentation_558762') !!}</a> {!! __('ui.if_necessary_668da4') !!}</p>
                        <p class="text-danger" x-text="pageProperties.connectionErrorMessage"></p>
                    </div>
                </div>
            </div>
        </div>
        @if('' !== $warning)
        <div class="row mt-3">
            <div class="col-lg-10 offset-lg-1">
                <div class="alert alert-warning" role="alert">
                    {!! $warning !!}
                </div>
            </div>
        </div>
        @endif
            {{--
        <div class="row mt-3">
            <div class="col-lg-10 offset-lg-1">
                <div class="card">
                    <div class="card-header">
                        Existing and historical import jobs
                    </div>
                    <div class="card-body">
                        <p>
                            This table shows you historical and current import jobs.
                            <span class="text-warning">This table does not work yet, stay tuned!</span>
                        </p>
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>Identifier</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>More details</th>
                            </tr>
                            </thead>
                            <tbody>
                            <template x-if="false === loading && 0 === importJobs.length">
                                <tr>
                                    <td colspan="4"><em>There are no existing import jobs.</em></td>
                                </tr>
                            </template>
                            <template x-if="true === loading && 0 === importJobs.length">
                                <tr>
                                    <td colspan="4"><em>Please wait while the disk is inspected for existing import jobs.</em></td>
                                </tr>
                            </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        --}}
        <div class="row mt-3">
            <div class="col-lg-10 offset-lg-1">
                <div class="card">
                    <div class="card-header">
                        {!! __('ui.create_a_new_import_job_1264ae') !!}
                    </div>
                    <div class="card-body">
                        <p>
                            {!! __('ui.to_start_importing_data_into_firefly_iii_select_yo_c8a8e1') !!}
                        </p>
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th style="width:33%;">{!! __('ui.import_data_souce_ac7139') !!}</th>
                                <th style="width:33%;">{!! __('ui.availability_faeaec') !!}</th>
                                <th>{!! __('ui.button_394f96') !!}</th>
                            </tr>
                            </thead>
                            <tbody>
                            <template x-for="flow in importFlows">
                                <tr>
                                    <td><span x-text="flow.title"></span>
                                        <span x-show="'' !== flow.explanation">
                                            <span>
                                        <br>
                                        <small class="text-muted" x-text="flow.explanation"></small>
                                                </span>
                                        </span>
                                    </td>
                                    <td>
                                        <span x-show="flow.loading" class="fas fa-cog fa-spin"></span>
                                        <small x-show="!flow.error && !flow.loading && !flow.enabled" class="text-danger">{!! __('ui.not_available_yet_23eb06') !!}</small>
                                        <span  x-show="!flow.error && !flow.loading &&  flow.enabled && !flow.authenticated" class="text-primary">{!! __('ui.needs_authentication_details_b82a47') !!}</span>
                                        <span  x-show="!flow.error && !flow.loading &&  flow.enabled &&  flow.authenticated" class="text-success">{!! __('ui.available_78945d') !!}</span>
                                        <span  x-show="flow.error" class="text-danger" x-text="flow.errorMessage"></span>
                                    </td>
                                    <td>
                                        <span x-show="flow.loading" class="fas fa-cog fa-spin"></span>
                                        <a x-show="!flow.error && !flow.loading && true === flow.enabled && false === flow.authenticated" :href="'{{ route('authenticate-flow.index', ['']) }}/' + flow.key" class="btn btn-sm btn-primary">{!! __('ui.authenticate_ea80ac') !!}</a>
                                        <a x-show="!flow.error && !flow.loading && true === flow.enabled && flow.authenticated" :href="'{{ route('new-import.index', ['']) }}/' + flow.key" class="btn btn-sm btn-success">{!! __('ui.start_a6122a') !!}</a>
                                    </td>
                                </tr>
                            </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="row" style="margin-top:1em;" id="importers">
            <div class="col-lg-10 offset-lg-1">
                <div class="card">
                    <div class="card-header">
                        {!! __('ui.extra_information_04e3c6') !!}
                    </div>
                    <div class="card-body">
                        <p>{!! __('ui.if_you_change_your_settings_you_may_need_to_press_63ece2') !!} <strong>{!! __('ui.start_over_b5e3d1') !!}</strong> {!! __('ui.for_the_settings_to_be_recognized_5c4443') !!} If you are in doubt if the button works: {!! __('ui.your_session_identifier_3c1eed') !!}
                            is "{{ $identifier }}" and should change every time you
                            press the @if(!$isDocker)
                                {!! __('ui.button_ab0dea') !!}
                            @else
                                {!! __('ui.button_or_restart_the_container_ce307c') !!}
                            @endif {!! __('ui.but_it_has_to_stay_the_same_when_you_simply_refres_f50413') !!}
                        </p>
                        <p>
                            <a class="btn btn-danger text-white btn-sm" href="{{ route('flush') }}"
                               data-bs-toggle="tooltip" data-bs-placement="top"
                               title="{!! __('ui.this_button_resets_your_progress_f21614') !!}">{!! __('ui.start_over_129b76') !!}</a>
                            <a class="btn btn-secondary btn-sm" onclick="window.location.reload(true)">{!! __('ui.only_refresh_the_page_b9739a') !!}</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('scripts')
    <script type="text/javascript">
        var tokenPageUrl = '{{ route('token.index') }}';
    </script>
    @vite(['src/pages/index/index.js'])
@endsection
