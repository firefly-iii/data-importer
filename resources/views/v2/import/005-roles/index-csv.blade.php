@extends('layout.v2')
@section('content')
    <div class="container">
        <div class="row mt-3">
            <div class="col-lg-10 offset-lg-1">
                <h1>{{ $mainTitle }}</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-10 offset-lg-1">
                <div class="card">
                    <div class="card-header">
                        {{ $subTitle }}
                    </div>
                    <div class="card-body">
                        <p>
                            {!! __('ui.set_up_the_meaning_of_each_column_in_your_file_875aba') !!}
                        </p>
                        <p>
                            {!! __('ui.each_column_in_your_importable_file_has_a_role_it__c2e539') !!}
                            {!! __('ui.by_configuring_these_roles_here_you_tell_the_impor_67fb3d') !!}
                            the data in each column. <a target="_blank"
                                                        href="https://docs.firefly-iii.org/references/data-importer/roles/">Read
                                {!! __('ui.the_documentation_c9f604') !!}</a> to learn more
                            {!! __('ui.about_this_process_dbd164') !!}
                        </p>
                        <p>
                            {!! __('ui.make_sure_you_map_at_least_or_the_import_will_fail_153c72') !!}
                        </p>
                        <ul>
                            <li>{!! __('ui.amount_b2f406') !!}</li>
                            <li>{!! __('ui.transaction_date_90c72f') !!}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @if(!$errors->isEmpty())
        <div class="row mt-3">
            <div class="col-lg-10 offset-lg-1">
                <div class="card">
                    <div class="card-header">
                        {!! __('ui.errors_851ff1') !!}
                    </div>
                    <div class="card-body">
                        <p class="text-danger">{!! __('ui.some_error_s_occurred_8f2c39') !!}</p>
                        <ul>
                            @foreach($errors->all() as $error)
                            <li class="text-danger">{{ $error }}</li>
                            @endforeach
                        </ul>
                        <p>
                            {!! __('ui.some_of_these_errors_can_be_ignored_to_try_again_p_22af91') !!}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @endif
        @if('' !== $warning)
        <div class="row mt-3">
            <div class="col-lg-12">
                <div class="alert alert-warning" role="alert">
                    {{$warning}}
                </div>
            </div>
        </div>
        @endif
        <div class="row mt-3">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        {!! __('ui.role_configuration_cf62d0') !!}
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('configure-roles.post', [$identifier]) }}" accept-charset="UTF-8">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}"/>
                            <table class="table">
                                <tr>
                                    <th>{!! __('ui.column_1976d7') !!}</th>
                                    <th>{!! __('ui.example_data_c13b2b') !!}</th>
                                    <th>{!! __('ui.role_bbbabd') !!}</th>
                                    <th>{!! __('ui.map_data_6b769c') !!}</th>
                                </tr>
                                @if($configuration->hasPseudoIdentifier())
                                    @php
                                        $pseudoIdentifier = $configuration->getPseudoIdentifier();
                                    @endphp
                                    <tr style="background-color: #f8f9fa;">
                                        <td>
                                            <strong>{{ __('import.pseudo_identifier_label') }}</strong>
                                            <br/>
                                            <span class="badge bg-info text-white">{{ __('import.pseudo_identifier_badge') }}</span>
                                            <br/>
                                            <span class="text-muted small">
                                                {{ __('import.pseudo_identifier_combines') }} {{ implode(', ', $pseudoIdentifier['source_columns']) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if(count($pseudoExamples) > 0)
                                                @foreach($pseudoExamples as $example)
                                                    <pre style="color:#999;margin-bottom:0;font-size:0.85em;">{{ $example['raw'] }}</pre>
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>
                                            <p class="form-text">
                                                <span class="text-muted small">{{ __('import.pseudo_identifier_locked_to') }}</span>
                                                <code class="small">{{ $pseudoIdentifier['role'] ?? 'unknown' }}</code>
                                            </p>
                                            <input type="hidden" name="pseudo_role" value="{{ $pseudoIdentifier['role'] ?? '' }}"/>
                                        </td>
                                        <td>
                                            &nbsp;
                                        </td>
                                    </tr>
                                @endif
                                @foreach($columns as $index => $column)
                                @php
                                    // Check if this column is part of the pseudo identifier (for display purposes)
                                    $isInPseudoIdentifier = false;
                                    if ($configuration->hasPseudoIdentifier()) {
                                        $pseudoIdentifier = $configuration->getPseudoIdentifier();
                                        if (in_array($index, $pseudoIdentifier['source_columns'] ?? [], true)) {
                                            $isInPseudoIdentifier = true;
                                        }
                                    }
                                @endphp
                                <tr>
                                    <td>
                                        {{ $column }}
                                        @if($isInPseudoIdentifier)
                                        <br/>
                                        <span class="badge bg-secondary">{{ __('import.pseudo_identifier_used_in') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if(count($examples[$index] ?? []) > 0)
                                            @foreach($examples[$index] as $example)
                                                <pre style="color:#e83e8c;margin-bottom:0;">{{ $example }}</pre>
                                          @endforeach
                                        @endif
                                    </td>
                                    <td>
                                        <select name="roles[{{ $index }}]" id="roles_{{ $index }}"
                                                class="form-control">
                                            @foreach($roles as $key => $role)
                                            <option value="{{ $key }}"
                                                    @if(($configuredRoles[$index] ?? false) === $key) selected @endif
                                                    label="{{ __('import.column_' . $key) }}">{{ __('import.column_'. $key) }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <label for="do_mapping_{{ $index }}">
                                            <input type="checkbox"
                                                   @if($configuredDoMapping[$index] ?? false) checked @endif
                                                   name="do_mapping[{{ $index }}]" id="do_mapping_{{ $index }}"
                                                   value="1"/>
                                        </label>
                                    </td>
                                </tr>
                                @endforeach
                            </table>
                            <div class="row">
                                <div class="col">
                                    @if(!$errors->isEmpty())
                                        <div class="form-check">
                                            <input type="checkbox" @if($ignoreWarnings)checked @endif name="ignore_warnings" id="ignore_warnings" value="1"/>
                                            <label class="form-check-label" for="ignore_warnings">
                                                {!! __('ui.ignore_the_warnings_in_the_role_selection_0b64c6') !!}
                                            </label>
                                        </div>
                                    @endif
                                </div>
                                <div class="col">
                                    <button type="submit" class="float-end btn btn-primary">{!! __('ui.submit_rarr_145440') !!}</button>
                                </div>
                            </div>


                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-lg-10 offset-lg-1">
                <div class="card">
                    <div class="card-body">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('configure-import.index', [$identifier]) }}" class="btn btn-secondary"><span
                                    class="fas fa-arrow-left"></span> {!! __('ui.go_back_to_configuration_94a50a') !!}</a>
                            <a href="{{ route('flush') }}" class="btn btn-danger text-white btn-sm"><span
                                    class="fas fa-redo-alt"></span> {!! __('ui.start_over_129b76') !!}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
