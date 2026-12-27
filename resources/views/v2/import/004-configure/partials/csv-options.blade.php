<div class="row mt-3">
    <div class="col-lg-10 offset-lg-1">
        <div class="card">
            <div class="card-header">
                {!! __('ui.csv_file_import_options_75788e') !!}
            </div>
            <div class="card-body">
                <div class="form-group row mb-3">
                    <div class="col-sm-3">{!! __('ui.headers_883d76') !!}</div>
                    <div class="col-sm-9">
                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   id="headers" name="headers" value="1"
                                   aria-describedby="headersHelp"
                                   @if($configuration->isHeaders()) checked @endif
                            >
                            <label class="form-check-label" for="headers">
                                {!! __('ui.yes_93cba0') !!}
                            </label><br>
                            <small id="headersHelp" class="form-text text-muted">
                                {!! __('ui.select_this_checkbox_when_your_importable_file_is__309818') !!}
                                and has headers on the first line of the
                                file.
                            </small>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-3">
                    <div class="col-sm-3">{!! __('ui.convert_to_utf_8_9e78bb') !!}</div>
                    <div class="col-sm-9">
                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   @if($configuration->isConversion()) checked @endif
                                   id="conversion" name="conversion" value="1"
                                   aria-describedby="conversionHelp">
                            <label class="form-check-label" for="conversion">
                                {!! __('ui.yes_93cba0') !!}
                            </label><br>
                            <small id="conversionHelp" class="form-text text-muted">
                                {!! __('ui.try_to_convert_your_file_to_utf_8_this_may_lead_to_c95777') !!}
                            </small>
                        </div>
                    </div>
                </div>

                <div class="form-group row mb-3">
                    <label for="delimiter" class="col-sm-3 col-form-label">{!! __('ui.csv_file_delimiter_ce9cc0') !!}</label>
                    <div class="col-sm-9">
                        <select id="delimiter" name="delimiter" class="form-control"
                                aria-describedby="delimiterHelp">
                            <option value="comma"
                                    @if('comma' === $configuration->getDelimiter()) selected @endif
                                    label="{!! __('ui.a_comma_b62921') !!}">{!! __('ui.a_comma_b62921') !!}
                            </option>
                            <option value="semicolon"
                                    @if('semicolon' === $configuration->getDelimiter()) selected
                                    @endif
                                    label="{!! __('ui.a_semicolon_0e821a') !!}">{!! __('ui.a_semicolon_0e821a') !!}
                            </option>
                            <option value="tab"
                                    @if('tab' === $configuration->getDelimiter()) selected @endif
                                    label="{!! __('ui.a_tab_invisible_86e3b0') !!}">{!! __('ui.a_tab_invisible_86e3b0') !!}
                            </option>
                        </select>
                        <small id="delimiterHelp" class="form-text text-muted">
                            {!! __('ui.if_your_file_is_a_csv_file_select_the_field_separa_1dc199') !!}
                        </small>
                    </div>
                </div>

                <div class="form-group row mb-3">
                    <label for="date" class="col-sm-3 col-form-label">{!! __('ui.date_format_534fd4') !!}</label>
                    <div class="col-sm-9">
                        <input type="text" name="date" class="form-control"
                               placeholder="{!! __('ui.date_format_534fd4') !!}" x-model="dateFormat"
                               value="{{ $configuration->getDate() ?? 'Y-m-d' }}"
                               @change="getParsedDate"
                               aria-describedby="dateHelp">
                        <small id="dateHelp" class="form-text text-muted">
                            {!! __('ui.1_read_more_about_the_date_format_703942') !!} <a
                                href="https://www.php.net/manual/en/datetime.format.php">{!! __('ui.on_this_page_a1762b') !!}</a><br>
                            {!! __('ui.2_make_sure_this_example_date_s_format_matches_you_b41b87') !!}
                            <strong x-show="!loadingParsedDate" x-text="parsedDateFormat">1984-09-17</strong>
                            <em x-show="loadingParsedDate" class="fas fa-cog fa-spin"></em>
                            <br>
                            {!! __('ui.3_if_your_file_contains_something_like_5_mei_2023__4310ff') !!} <code>nl:d F Y</code>
                        </small>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
