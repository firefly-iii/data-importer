@extends('layout.v2')
@section('content')

    <!-- another tiny hack to get data from a to b -->
    <span id="data-helper" data-identifier="{{ $identifier }}"></span>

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
                            {!! __('ui.data_submission_to_firefly_iii_196e34') !!}
                        </div>
                        <!-- show start of process button -->
                        <div x-show="showStartButton()" class="card-body">
                            <p>
                                {!! __('ui.your_converted_content_will_be_submitted_to_your_f_c22f3c') !!} <strong>{!! __('ui.start_job_fec8cf') !!}</strong> {!! __('ui.to_start_e3021d') !!}
                            </p>
                            <p>
                                <button class="btn btn-success float-end text-white" type="button" @click="startJobButton">{!! __('ui.start_job_fec8cf') !!}
                                    &rarr;
                                </button>
                            </p>
                        </div>
                        <div x-show="showWaitingButton()" class="card-body">
                            <p><span class="fas fa-cog fa-spin"></span> {!! __('ui.please_wait_for_the_job_to_start_5ea0e7') !!}</p>
                        </div>
                        <div x-show="showTooManyChecks()" class="card-body">
                            <p>
                                <em class="fa-solid fa-clock"></em>
                                <strong>{!! __('ui.job_still_running_19a637') !!}</strong> - The import submission is taking longer than expected (<span x-text="checkCount"></span> seconds) {!! __('ui.but_is_likely_still_processing_in_the_background_9650d4') !!}
                            </p>
                            <p>
                                {!! __('ui.large_imports_with_many_transactions_can_take_20_m_8179b0') !!}
                            </p>
                            <div class="alert alert-info">
                                <strong>{!! __('ui.what_you_can_do_9dac51') !!}</strong>
                                <ul class="mb-2">
                                    <li>{!! __('ui.click_refresh_status_below_to_check_if_the_job_has_a80bf1') !!}</li>
                                    <li>{!! __('ui.check_your_firefly_iii_installation_directly_to_se_f719d9') !!}</li>
                                    <li>{!! __('ui.wait_a_few_more_minutes_and_try_refreshing_this_pa_382d9a') !!}</li>
                                </ul>
                                <button x-show="manualRefreshAvailable" @click="refreshStatus()" class="btn btn-primary btn-sm">
                                    <span class="fas fa-sync-alt"></span> {!! __('ui.refresh_status_e8e7d3') !!}
                                </button>
                            </div>
                        </div>
                        <div x-show="showPostError()" class="card-body">
                            <p class="text-danger">
                                {!! __('ui.the_submission_could_not_be_started_or_failed_due__c5f4f7') !!}
                                {!! __('ui.sorry_about_this_f02bca') !!}
                            </p>
                            <p x-show="'' !== post.result" x-text="post.result"></p>
                            <x-conversion-messages />
                        </div>

                        <div x-show="showWhenRunning()" class="card-body">
                            <p>
                                <span class="fas fa-cog fa-spin"></span> {!! __('ui.the_submission_is_running_please_wait_messages_may_cc7d26') !!}
                            </p>
                            <div class="progress">
                                <div aria-valuemax="100" aria-valuemin="0"
                                     :aria-valuenow="getProgressPercentage()"
                                     :class="hasProgressData() ? 'progress-bar' : 'progress-bar progress-bar-striped progress-bar-animated'"
                                     role="progressbar"
                                     :style="'width: ' + getProgressWidth()"></div>
                            </div>
                            <div x-show="hasProgressData()" class="text-center mt-2">
                                <small class="text-muted" x-text="getProgressDisplay()"></small>
                            </div>
                            <x-conversion-messages />
                        </div>
                        <div x-show="showWhenDone()" class="card-body">
                            <p>
                                {!! __('ui.the_submission_routine_has_finished_errors_and_mes_352f85') !!}
                            </p>
                            <x-conversion-messages />
                        </div>
                        <div x-show="showIfError()" class="card-body">
                            <p class="text-danger">
                                {!! __('ui.the_submission_could_not_be_started_or_failed_due__c5f4f7') !!}
                                {!! __('ui.sorry_about_this_f02bca') !!}
                            </p>
                            <x-conversion-messages />
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="row mt-3">
            <div class="col-lg-10 offset-lg-1">
                <div class="card">
                    <div class="card-body">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ $jobBackUrl }}" class="btn btn-secondary"><span class="fas fa-arrow-left"></span>
                                {!! __('ui.go_back_to_the_previous_step_3df124') !!}</a>
                            <a class="btn btn-danger text-white btn-sm" href="{{ route('flush') }}" data-bs-toggle="tooltip"
                               data-bs-placement="top" title="{!! __('ui.if_the_submission_seems_stuck_you_can_reset_it_6ef3d3') !!}"><span
                                    class="fas fa-redo-alt"></span> {!! __('ui.start_over_129b76') !!}</a>
                            <a class="btn btn-info text-white btn-sm" href="{{ route('configure-import.download', [$identifier]) }}"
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
    @vite(['src/pages/submit/index.js'])
@endsection
