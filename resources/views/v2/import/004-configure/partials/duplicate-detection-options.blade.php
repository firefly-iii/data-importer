<div class="row mt-3">
    <div class="col-lg-10 offset-lg-1">
        <div class="card">
            <div class="card-header">
                {!! __('ui.duplicate_transaction_detection_fb1cad') !!}
            </div>
            <div class="card-body">
                <div class="col-sm-9 offset-sm-3">
                    <p class="text-muted">
                        {!! __('ui.firefly_iii_can_automatically_detect_duplicate_tra_daa657') !!}
                        {!! __('ui.you_want_more_control_over_this_process_read_more__0f98cc') !!} <a
                            href="https://docs.firefly-iii.org/how-to/data-importer/import/duplicates/"
                            target="_blank">{!! __('ui.the_documentation_c9f604') !!}</a>.
                    </p>
                </div>

                @if('file' === $flow)
                    <div class="form-group row mb-3">
                        <label for="X" class="col-sm-3 col-form-label">{!! __('ui.general_detection_options_338d48') !!}</label>
                        <div class="col-sm-9">
                            <div class="form-check">
                                <input class="form-check-input"
                                       @if($configuration->isIgnoreDuplicateLines()) checked @endif
                                       type="checkbox" value="1" id="ignore_duplicate_lines"
                                       name="ignore_duplicate_lines" aria-describedby="duplicateHelp">
                                <label class="form-check-label" for="ignore_duplicate_lines">
                                    {!! __('ui.do_not_import_duplicate_lines_or_entries_in_the_im_9dfcf9') !!}
                                </label>
                                <br>
                                <small class="form-text text-muted" id="duplicateHelp">
                                    {!! __('ui.whatever_method_you_choose_ahead_it_s_smart_to_mak_880d10') !!}
                                </small>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="form-group row mb-3">
                    <label for="duplicate_detection_method" class="col-sm-3 col-form-label">{!! __('ui.detection_method_58ce67') !!}</label>
                    <div class="col-sm-9">
                        <select id="duplicate_detection_method" name="duplicate_detection_method" x-model="detectionMethod"
                                class="form-control" aria-describedby="duplicate_detection_method_help">
                            <option label="{!! __('ui.no_duplicate_detection_e681a4') !!}"
                                    @if('none' === $configuration->getDuplicateDetectionMethod()) selected @endif
                                    value="none">{!! __('ui.no_duplicate_detection_e681a4') !!}
                            </option>
                            <option label="{!! __('ui.content_based_2f7103') !!}"
                                    @if('classic' === $configuration->getDuplicateDetectionMethod()) selected @endif
                                    value="classic">{!! __('ui.content_based_detection_c3487b') !!}
                            </option>
                            <option label="{!! __('ui.identifier_based_256d85') !!}"
                                    @if('cell' === $configuration->getDuplicateDetectionMethod()) selected @endif
                                    value="cell">{!! __('ui.identifier_based_detection_153870') !!}
                            </option>
                        </select>
                        <small id="duplicate_detection_method_help" class="form-text text-muted">
                            {!! __('ui.for_more_details_on_these_detection_method_see_d0830c') !!} <a
                                href="https://docs.firefly-iii.org/references/data-importer/duplicate-detection/"
                                target="_blank">{!! __('ui.the_documentation_c9f604') !!}</a>. {!! __('ui.if_you_re_not_sure_don_t_change_it_0b9f85') !!}
                        </small>
                    </div>
                </div>
                @if('file' === $flow)
                    <div class="form-group row mb-3" id="unique_column_index_holder" x-show="'cell' === detectionMethod">
                        <label for="unique_column_index" class="col-sm-3 col-form-label">{!! __('ui.unique_column_index_es_3010dd') !!}</label>
                        <div class="col-sm-9">
                            <input type="text" name="unique_column_index" class="form-control"
                                   id="unique_column_index" placeholder="{!! __('ui.column_index_e_g_0_or_0_3_5_faf53e') !!}"
                                   value="{{ $configuration->getUniqueColumnIndexDisplay() }}"
                                   aria-describedby="unique_column_index_help">
                            <small id="unique_column_index_help" class="form-text text-muted">
                                {!! __('ui.this_field_is_only_relevant_for_the_identifier_bas_8e0356') !!}
                                {!! __('ui.indicate_which_column_s_contain_the_unique_identif_c76e19') !!}
                                <br><strong>Single column:</strong> Enter one number (e.g., <code>0</code>)
                                <br><strong>Composite identifier:</strong> Enter comma-separated numbers (e.g., <code>0,3,5</code>) to combine multiple columns
                            </small>
                        </div>
                    </div>
                @endif

                <div class="form-group row" id="unique_column_type_holder" x-show="'cell' === detectionMethod">
                    <label for="unique_column_type" class="col-sm-3 col-form-label">{!! __('ui.unique_column_type_9f18d4') !!}</label>
                    <div class="col-sm-9">
                        <select id="unique_column_type" name="unique_column_type" class="form-control"
                                aria-describedby="unique_column_type_help">
                            @foreach($uniqueColumns as $columnType => $columnName)
                                <option label="{{ $columnName }}"
                                        @if($configuration->getUniqueColumnType() === $columnType) selected @endif
                                        value="{{ $columnType }}">{{ $columnName }}</option>
                            @endforeach
                        </select>

                        <small id="unique_column_type_help" class="form-text text-muted">
                            {!! __('ui.this_field_is_only_relevant_for_the_identifier_bas_8e0356') !!}
                            {!! __('ui.select_the_type_of_value_you_expect_in_the_unique__e55ee0') !!}
                        </small>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
