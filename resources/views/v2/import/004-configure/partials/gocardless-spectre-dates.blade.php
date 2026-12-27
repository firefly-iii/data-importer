<div class="row mt-3">
    <div class="col-lg-10 offset-lg-1">
        <div class="card">
            <div class="card-header">
                {!! __('ui.date_range_import_options_af162f') !!}
            </div>
            <div class="card-body">
                <div class="form-group row mb-3">
                    <label for="default_account" class="col-sm-3 col-form-label">{!! __('ui.date_range_08ee10') !!}</label>
                    <div class="col-sm-9">
                        <div class="form-check">
                            <input class="form-check-input date-range-radio" id="date_range_all"
                                   type="radio" name="date_range" value="all" x-model="dateRange"
                                   @if('all' === $configuration->getDateRange()) checked @endif
                                   aria-describedby="rangeHelp"/>
                            <label class="form-check-label" for="date_range_all">Import
                                everything</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input date-range-radio" id="date_range_partial"
                                   type="radio" name="date_range" x-model="dateRange"
                                   value="partial"
                                   @if('partial' === $configuration->getDateRange()) checked @endif
                                   aria-describedby="rangeHelp"/>
                            <label class="form-check-label" for="date_range_partial">Go back some
                                time</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input date-range-radio" id="date_range_range"
                                   type="radio" name="date_range" value="range" x-model="dateRange"
                                   @if('range' === $configuration->getDateRange()) checked @endif
                                   aria-describedby="rangeHelp"/>
                            <label class="form-check-label" for="date_range_range">Import a specific
                                range</label>
                            <small id="rangeHelp" class="form-text text-muted">
                                <br>What range to grab from your bank through
                                @if('nordigen' === $flow)
                                    GoCardless?
                                @endif
                                @if('spectre' === $flow)
                                    Spectre?
                                @endif
                            </small>
                        </div>


                    </div>
                </div>

                <div class="form-group row mb-3" id="date_range_partial_settings_one" x-show="'partial' === dateRange">
                    <div class="col-sm-3">
                        {!! __('ui.go_back_this_period_e5c07e') !!}
                    </div>
                    <div class="col-sm-3">
                        <input
                            name="date_range_number"
                            id="date_range_number"
                            class="form-control" value="{{ $configuration->getDateRangeNumber() }}"
                            type="number" step="1" min="1" max="365">
                    </div>
                    <div class="col-sm-6">
                        <select class="form-control"
                                name="date_range_unit"
                                id="date_range_unit">
                            <option
                                @if('d' === $configuration->getDateRangeUnit()) selected @endif
                            value="d" label="{!! __('ui.days_44fdec') !!}">{!! __('ui.days_44fdec') !!}
                            </option>
                            <option
                                @if('w' === $configuration->getDateRangeUnit()) selected @endif
                            value="w" label="{!! __('ui.weeks_ae60f1') !!}">{!! __('ui.weeks_ae60f1') !!}
                            </option>
                            <option
                                @if('m' === $configuration->getDateRangeUnit()) selected @endif
                            value="m" label="{!! __('ui.months_da36cf') !!}">{!! __('ui.months_da36cf') !!}
                            </option>
                            <option
                                @if('y' === $configuration->getDateRangeUnit()) selected @endif
                            value="y" label="{!! __('ui.years_75aeb9') !!}">{!! __('ui.years_75aeb9') !!}
                            </option>
                        </select>
                    </div>
                </div>
                <div class="form-group row mb-3" id="date_range_partial_settings_two" x-show="'partial' === dateRange">
                    <div class="col-sm-3">
                        {!! __('ui.stop_when_you_reach_transactions_newer_than_b891c0') !!}
                    </div>
                    <div class="col-sm-3">
                        <input
                            name="date_range_not_after_number"
                            id="date_range_not_after_number"
                            class="form-control" value="{{ $configuration->getDateRangeNotAfterNumber() }}"
                            type="number" step="1" min="0" max="365">
                    </div>
                    <div class="col-sm-6">
                        <select class="form-control"
                                name="date_range_not_after_unit"
                                id="date_range_not_after_unit">
                            <option
                                @if('' === $configuration->getDateRangeNotAfterUnit()) selected @endif
                            value="" label="(import all transactions)">(import all transactions)
                            </option>
                            <option
                                @if('d' === $configuration->getDateRangeNotAfterUnit()) selected @endif
                            value="d" label="{!! __('ui.days_ago_7a1af3') !!}">{!! __('ui.days_ago_7a1af3') !!}
                            </option>
                            <option
                                @if('w' === $configuration->getDateRangeNotAfterUnit()) selected @endif
                            value="w" label="{!! __('ui.weeks_ago_da0387') !!}">{!! __('ui.weeks_ago_da0387') !!}
                            </option>
                            <option
                                @if('m' === $configuration->getDateRangeNotAfterUnit()) selected @endif
                            value="m" label="{!! __('ui.months_ago_b3a98d') !!}">{!! __('ui.months_ago_b3a98d') !!}
                            </option>
                            <option
                                @if('y' === $configuration->getDateRangeNotAfterUnit()) selected @endif
                            value="y" label="{!! __('ui.years_ago_99c204') !!}">{!! __('ui.years_ago_99c204') !!}
                            </option>
                        </select>
                        <p class="text-muted">
                            {!! __('ui.leave_the_number_to_0_and_the_unit_to_import_all_t_bb6e6d') !!}<br>
                            {!! __('ui.example_if_you_set_it_to_5_and_days_ago_the_import_5f1a69') !!}
                        </p>
                    </div>
                </div>

                <div class="form-group row mb-3" id="date_range_range_settings" x-show="'range' === dateRange">
                    <div class="col-sm-3">
                        {!! __('ui.date_range_settings_from_to_e70de0') !!}
                    </div>
                    <div class="col-sm-4">
                        <input type="date" name="date_not_before" class="form-control"
                               value="{{ $configuration->getDateNotBefore() }}">
                    </div>
                    <div class="col-sm-4">
                        <input type="date" name="date_not_after" class="form-control"
                               value="{{ $configuration->getDateNotAfter() }}">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end of date range options -->
