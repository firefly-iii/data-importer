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
                        <p>{!! __('ui.map_data_in_your_import_to_your_firefly_iii_instan_a63b1b') !!}</p>
                        <p>
                            {!! __('ui.entries_in_your_import_may_already_exist_in_anothe_be6c1f') !!}
                            {!! __('ui.instance_be_sure_to_142886') !!} <a target="_blank"
                                                    href="https://docs.firefly-iii.org/how-to/data-importer/import/map-data/">
                                {!! __('ui.check_out_the_documentation_acb557') !!}</a>, {!! __('ui.because_this_is_where_the_magic_happens_496635') !!}
                        </p>
                        <p class="text-info">
                            {!! __('ui.account_names_with_lots_nbsp_nbsp_nbsp_nbsp_of_nbs_e36bd2') !!}
                            {!! __('ui.those_spaces_fear_not_those_will_be_perfectly_pres_fa869a') !!}
                        </p>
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
                        <ul>
                            @foreach($errors->all() as $error)
                            <li class="text-danger">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @endif
        <div class="row mt-3">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        {!! __('ui.form_d359c6') !!}
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('data-mapping.index', [$identifier]) }}" accept-charset="UTF-8">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}"/>
                            @foreach($data as $index => $row)
                            <h3>{{ $index }}: {{ __('import.column_'.$row['role']) }}</h3>
                            <table class="table">
                                <tr>
                                    <th style="width:50%;">{!! __('ui.field_value_ffb8f3') !!}</th>
                                    <th style="width:50%;">{!! __('ui.mapped_to_aa6f35') !!}</th>
                                </tr>
                                @foreach($row['values'] as $valueIndex => $value)
                                <tr>
                                    <td>
                                        <pre style="color:#e83e8c;">{{ $value }}</pre>
                                        <input type="hidden" name="values[{{ $index }}][{{ $loop->index }}]"
                                               value="{{ $value }}"/>
                                    </td>
                                    <td>
                                        <select name="mapping[{{ $index }}][{{ $loop->index }}]"
                                                class="form-control">
                                            <option value="0" label="{!! __('ui.do_not_map_automap_95499f') !!}">{!! __('ui.do_not_map_automap_b3523d') !!}
                                            </option>
                                            @foreach($row['mapping_data'] as $key => $maps)
                                            <!-- if is array go one level deeper -->
                                            @if(is_iterable($maps))
                                            <optgroup label="{{ $key }}">
                                                @foreach($maps as $singleId => $singleEntry)
                                                <option
                                                    @if($singleId === ($row['mapped'][$value] ?? false)) selected @endif
                                                    label="{{ $singleEntry }}"
                                                    value="{{ $singleId }}">
                                                    {{ $singleEntry }}
                                                </option>
                                                @endforeach
                                            </optgroup>
                                            @else
                                            <option
                                                @if($key === ($row['mapped'][$value] ?? false)) selected @endif
                                                    label="{{ $maps }}" value="{{ $key }}">
                                                {{ $maps }}
                                            </option>
                                            @endif
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                @endforeach
                            </table>
                            @endforeach
                            <button type="submit" class="btn btn-primary float-end">{!! __('ui.submit_rarr_145440') !!}</button>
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
                            <a href="{{ route('configure-roles.index', [$identifier]) }}" class="btn btn-secondary"><span
                                    class="fas fa-arrow-left"></span> {!! __('ui.go_back_to_the_previous_step_3df124') !!}</a>
                            <a href="{{ route('flush') }}" class="btn btn-danger text-white btn-sm"><span
                                    class="fas fa-redo-alt"></span> {!! __('ui.start_over_129b76') !!}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
