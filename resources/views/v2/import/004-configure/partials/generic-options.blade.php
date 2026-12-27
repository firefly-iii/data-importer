<div class="row mt-3">
    <div class="col-lg-10 offset-lg-1">
        <div class="card">
            <div class="card-header">
                {!! __('ui.various_import_options_5e3b1f') !!}
            </div>
            <div class="card-body">
                <div class="form-group row mb-3">
                    <label for="default_account" class="col-sm-3 col-form-label">{!! __('ui.default_import_account_1dbf4e') !!}</label>
                    <div class="col-sm-9">
                        <select id="default_account" name="default_account" class="form-control"
                                aria-describedby="defaultAccountHelp">
                            @foreach($applicationAccounts as $accountGroup => $accountList)
                                <optgroup label="{{ $accountGroup }}">
                                    {% for account in accountList %}
                                    @foreach($accountList as $account)
                                        <option
                                            @if($configuration->getDefaultAccount() === $account->id) selected @endif
                                        value="{{ $account->id }}"
                                            label="{{ $account->name }}">{{ $account->name }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <small id="defaultAccountHelp" class="form-text text-muted">
                            {!! __('ui.select_the_asset_account_you_want_to_link_transact_4317f9') !!}
                        </small>
                    </div>
                </div>
                <div class="form-group row mb-3">
                    <div class="col-sm-3">{!! __('ui.rules_1f4da9') !!}</div>
                    <div class="col-sm-9">
                        <div class="form-check">
                            <input class="form-check-input"
                                   @if($configuration->isRules()) checked @endif
                                   type="checkbox" id="rules" name="rules" value="1"
                                   aria-describedby="rulesHelp">
                            <label class="form-check-label" for="rules">
                                {!! __('ui.yes_93cba0') !!}
                            </label>
                            <small id="rulesHelp" class="form-text text-muted">
                                <br>{!! __('ui.select_if_you_want_firefly_iii_to_apply_your_rules_91b3e4') !!}
                            </small>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-3">
                    <div class="col-sm-3">{!! __('ui.run_webhooks_32801c') !!}</div>
                    <div class="col-sm-9">
                        <div class="form-check">
                            <input class="form-check-input"
                                   @if($configuration->isWebhooks()) checked @endif
                                   type="checkbox" id="webhooks" name="webhooks" value="1"
                                   aria-describedby="webhooksHelp">
                            <label class="form-check-label" for="webhooks">
                                {!! __('ui.yes_93cba0') !!}
                            </label>
                            <small id="webhooksHelp" class="form-text text-muted">
                                <br>{!! __('ui.select_if_you_want_firefly_iii_to_run_webhooks_for_7b2ed5') !!}
                            </small>
                        </div>
                    </div>
                </div>
                <div class="form-group row mb-3">
                    <div class="col-sm-3">{!! __('ui.import_tag_e7f4ec') !!}</div>
                    <div class="col-sm-9">
                        <div class="form-check">
                            <input class="form-check-input"
                                   @if($configuration->isAddImportTag()) checked @endif
                                   type="checkbox" id="add_import_tag" name="add_import_tag" value="1"
                                   aria-describedby="add_import_tagHelp">
                            <label class="form-check-label" for="add_import_tag">
                                {!! __('ui.yes_93cba0') !!}
                            </label>
                            <small id="add_import_tagHelp" class="form-text text-muted">
                                <br>{!! __('ui.when_selected_firefly_iii_will_add_a_tag_to_each_i_e5a9a8') !!}
                            </small>
                        </div>
                    </div>
                </div>
                <!-- both camt and csv support custom tag -->
                <div class="form-group row mb-3">
                    <label for="date" class="col-sm-3 col-form-label">{!! __('ui.custom_import_tag_e1255b') !!}</label>
                    <div class="col-sm-9">
                        <input type="text" name="custom_tag" class="form-control" id="custom_tag"
                               placeholder="{!! __('ui.custom_import_tag_e1255b') !!}"
                               value="{{ $configuration->getCustomTag() }}"
                               aria-describedby="custom_tagHelp">
                        <small id="custom_tagHelp" class="form-text text-muted">
                            {!! __('ui.you_can_set_your_own_import_tag_to_easily_distingu_a42efe') !!}
                            <a href="https://docs.firefly-iii.org/how-to/data-importer/advanced/custom-import-tag/" target="_blank">{!! __('ui.read_more_in_the_documentation_a02412') !!}</a>.
                        </small>
                    </div>
                </div>

                <div class="form-group row mb-3">
                    <div class="col-sm-3">{!! __('ui.map_data_ed5615') !!}</div>
                    <div class="col-sm-9">
                        <div class="form-check">
                            <input class="form-check-input"
                                   @if($configuration->isMapAllData()) checked @endif
                                   type="checkbox"
                                   id="map_all_data"
                                   name="map_all_data" value="1" aria-describedby="mapAllDataHelp">
                            <label class="form-check-label" for="map_all_data">
                                {!! __('ui.yes_93cba0') !!}
                            </label>
                            <small id="mapAllDataHelp" class="form-text text-muted">
                                <br>{!! __('ui.you_get_the_opportunity_to_link_your_data_to_exist_93516e') !!}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
