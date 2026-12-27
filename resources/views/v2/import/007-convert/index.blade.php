@extends('layout.v2')
@section('content')

    <!-- another tiny hack to get data from a to b -->
    <span id="data-helper" data-flow="{{ $flow }}" data-identifier="{{ $identifier }}" data-url="{{ $nextUrl }}"></span>

    <div class="container" x-data="index">
        <div class="row mt-3">
            <div class="col-lg-10 offset-lg-1">
                <h1>{{ $mainTitle }}</h1>
            </div>
        </div>
        <div id="app">
            <div class="row mt-3">
                <div class="col-lg-10 offset-lg-1">
                    <div class="card">
                        <div class="card-header">
                            {!! __('ui.data_conversion_44fadf') !!}
                        </div>
                        <!-- show start of process button -->
                        <div x-show="showStartButton()" class="card-body">
                            <p>
                                {!! __('ui.the_first_step_in_the_import_process_is_a_e232f4') !!} <strong>{!! __('ui.conversion_8a496e') !!}</strong>.
                                <span x-show="'file' === flow">{!! __('ui.the_csv_file_you_uploaded_5f6365') !!}</span>
                                <span x-show="'file' !== flow">{!! __('ui.the_downloaded_transactions_ee98bb') !!}</span>
                                {!! __('ui.will_be_converted_to_firefly_iii_compatible_transa_290514') !!} <strong>{!! __('ui.start_a6122a') !!}
                                    job</strong> {!! __('ui.to_start_e3021d') !!}
                            </p>
                            <p>
                                <button class="btn btn-success float-end text-white" type="button"
                                        @click="startJobButton">{!! __('ui.start_job_fec8cf') !!}
                                    &rarr;
                                </button>
                            </p>
                        </div>
                        <div x-show="showWaitingButton()" class="card-body">
                            <p><span class="fas fa-cog fa-spin"></span> {!! __('ui.please_wait_for_the_job_to_start_5ea0e7') !!}</p>
                        </div>
                        <div x-show="showTooManyChecks()" class="card-body">
                            <p>
                                <em class="fa-solid fa-face-dizzy"></em>
                                {!! __('ui.the_data_importer_has_been_polling_for_more_than_3acb3f') !!} <span x-text="checkCount"></span>
                                {!! __('ui.seconds_it_has_stopped_to_prevent_eternal_loops_c83439') !!}</p>
                        </div>
                        <div x-show="showPostError()" class="card-body">
                            <p class="text-danger">
                                {!! __('ui.the_conversion_could_not_be_started_or_failed_due__4a2743') !!}
                                {!! __('ui.sorry_about_this_f02bca') !!}
                            </p>
                            <p x-show="'' !== post.result" x-text="post.result"></p>
                            <x-conversion-messages/>
                        </div>

                        <div x-show="showWhenRunning()" class="card-body">
                            <p>
                                <span class="fas fa-cog fa-spin"></span> {!! __('ui.the_conversion_is_running_please_wait_59e676') !!}
                                {!! __('ui.messages_may_appear_below_the_progress_bar_c65d89') !!}
                            </p>
                            <div class="progress">
                                <div aria-valuemax="100" aria-valuemin="0"
                                     aria-valuenow="100" class="progress-bar progress-bar-striped progress-bar-animated"
                                     role="progressbar" style="width: 100%"></div>
                            </div>
                            <x-conversion-messages/>
                        </div>
                        <div x-show="showWhenDone()" class="card-body">
                            <p>
                                <span class="fas fa-sync fa-spin"></span> {!! __('ui.the_conversion_routine_has_finished_please_wait_to_424ef0') !!}
                            </p>
                            <x-conversion-messages/>
                        </div>
                        <div x-show="showIfError()" class="card-body">
                            <p class="text-danger">
                                {!! __('ui.the_conversion_could_not_be_started_or_failed_due__4a2743') !!}
                                {!! __('ui.sorry_about_this_f02bca') !!}
                            </p>
                            <x-conversion-messages/>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- New Account Creation Section (SimpleFIN + Nordigen + Lunch Flow) -->
        @if(config('importer.providers.'.$flow.'.supports_new_accounts') && count($newAccountsToCreate) > 0)
            <div class="row mt-3">
                <div class="col-lg-10 offset-lg-1">
                    <div class="card border-warning">
                        <div class="card-header">
                            <h5 class="mb-0"><span class="fas fa-plus-circle"></span> {!! __('ui.new_accounts_to_create_8093c0') !!}</h5>
                        </div>
                        <div class="card-body">
                            <p class="text-muted">
                                {!! __('ui.the_following_accounts_will_be_created_in_firefly__256e2f') !!}
                                can customize their settings below or proceed with the default values.
                            </p>

                            @foreach($newAccountsToCreate as $accountId => $accountData)
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6 class="card-title">{{ $accountData['name'] ?? 'New account' }}</h6>
                                                <small class="text-muted">{!! __('ui.account_b94df8') !!} {{ $accountId }}</small>
                                            </div>
                                            <div class="col-md-6">
                                                <form class="new-account-form" data-account-id="{{ $accountId }}">
                                                    <input type="hidden" name="liability_type" value="{{ $accountData['liability_type'] ?? '' }}">
                                                    <input type="hidden" name="liability_direction" value="{{ $accountData['liability_direction'] ?? '' }}">
                                                    <div class="form-group mb-2">
                                                        <label class="form-label">{!! __('ui.account_name_a8f695') !!}</label>
                                                        <input type="text" class="form-control form-control-sm"
                                                               name="account_name"
                                                               value="{{ $accountData['name'] ?? '' }}" required>
                                                    </div>

                                                    <div class="form-group mb-2">
                                                        <label class="form-label">{!! __('ui.account_type_59aaf2') !!}</label>
                                                        <select class="form-control form-control-sm" name="account_type"
                                                                required>
                                                            <option value="asset" @if($accountData['type'] === 'asset') selected @endif>{!! __('ui.asset_account_6ee25d') !!}</option>
                                                            <option value="liabilities" @if($accountData['type'] === 'liabilities') selected @endif>{!! __('ui.liability_account_eb0c32') !!}</option>
                                                        </select>
                                                        <small class="form-text text-muted">{!! __('ui.smart_default_asset_account_recommended_for_most_a_98de3e') !!}</small>
                                                    </div>

                                                    <div class="form-group mb-2">
                                                        <label class="form-label">{!! __('ui.currency_77295c') !!}</label>
                                                        <input type="text" class="form-control form-control-sm"
                                                               name="account_currency"
                                                               value="{{ $accountData['currency'] ?? 'EUR' }}"
                                                               maxlength="12" required>
                                                        <small class="form-text text-muted">{!! __('ui.3_letter_currency_code_095ac1') !!}</small>
                                                    </div>

                                                    <div class="form-group mb-2">
                                                        <label class="form-label">{!! __('ui.opening_balance_optional_446db5') !!}</label>
                                                        <input type="number" step="0.01"
                                                               class="form-control form-control-sm"
                                                               name="opening_balance" placeholder="0.00">
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                            <div class="alert alert-info">
                                <small>
                                    <span class="fas fa-info-circle"></span>
                                    {!! __('ui.these_accounts_will_be_created_automatically_when__51be2b') !!}
                                    {!! __('ui.you_can_modify_the_details_above_or_proceed_with_t_0f21ce') !!}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        <!-- end of simplefin code -->

        <div class="row mt-3">
            <div class="col-lg-10 offset-lg-1">
                <div class="card">
                    <div class="card-body">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ $jobBackUrl }}" class="btn btn-secondary"><span
                                        class="fas fa-arrow-left"></span>
                                {!! __('ui.go_back_to_the_previous_step_3df124') !!}</a>
                            <a class="btn btn-danger text-white btn-sm" href="{{ route('flush') }}"
                               data-bs-toggle="tooltip"
                               data-bs-placement="top" title="{!! __('ui.if_the_conversion_seems_stuck_you_can_reset_it_826db2') !!}"><span
                                        class="fas fa-redo-alt"></span> {!! __('ui.start_over_129b76') !!}</a>
                            <a class="btn btn-info text-white btn-sm"
                               href="{{ route('configure-import.download', [$identifier]) }}"
                               data-bs-toggle="tooltip" data-bs-placement="top"
                               title="{!! __('ui.you_can_download_a_configuration_file_of_your_impo_3202fa') !!}">
                                <span class="fas fa-download"></span> {!! __('ui.download_configuration_file_1f0c3a') !!}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection
@section('scripts')
    @vite(['src/pages/conversion/index.js'])
@endsection
