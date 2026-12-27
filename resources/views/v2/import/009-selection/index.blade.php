@extends('layout.v2')
@section('content')

    <div class="container" x-data="bankSelection" data-flow="{{ $flow }}">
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
                        <p>
                            @if($flow === 'eb')
                            Select your country and the bank you would like to import from using Enable Banking.
                            @else
                            Select your country and the bank you would like to import from.
                            If you would like some support, <a href="https://docs.firefly-iii.org/how-to/data-importer/import/gocardless/"
                                                               target="_blank">{!! __('ui.check_out_the_documentation_acb557') !!} for this
                                page.</a>
                            @endif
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
                        Errors
                    </div>
                    <div class="card-body">
                        <p class="text-danger">{!! __('ui.some_error_s_occurred_8f2c39') !!}</p>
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
        <form method="post" action="{{ $flow === 'eb' ? route('eb-select-bank.post', [$identifier]) : route('select-bank.post', [$identifier]) }}" accept-charset="UTF-8">
            <input type="hidden" name="_token" value="{{ csrf_token() }}"/>
            <div class="row mt-3">
                <div class="col-lg-10 offset-lg-1">
                    <div class="card">
                        <div class="card-header">
                            {!! __('ui.select_country_8b144f') !!}
                        </div>
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="country" class="col-sm-3 col-form-label">{!! __('ui.country_59716c') !!}</label>
                                <div class="col-sm-9">
                                    <select class="form-control"
                                            name="country"
                                            x-model="selectedCountry">
                                        <option label="{!! __('ui.no_selection_144508') !!}" value="XX">{!! __('ui.no_selection_144508') !!}</option>
                                        @if($flow === 'eb')
                                            @foreach($countries as $code => $name)
                                            <option label="{{ $name }}"
                                                    @if($code === $selectedCountry)selected="selected"@endif
                                                    value="{{ $code }}">{{ $name }}</option>
                                            @endforeach
                                        @else
                                            @foreach($response as $country)
                                            <option label="{{ $countries[$country->code] ?? 'Unknown' }}"
                                                    @if($country->code == $configuration->getNordigenCountry())selected="selected"@endif
                                                    value="{{ $country->code }}">{{ $countries[$country->code] ?? 'Unknown' }}</option>
                                            @endforeach
                                        @endif
                                    </select>

                                    <small class="form-text text-muted">
                                        {!! __('ui.which_country_is_your_bank_in_34fb83') !!}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($flow === 'eb' && $response !== null)
                {{-- Enable Banking: single country's banks --}}
                <div class="row mt-3 bank-box" x-show="'{{ $selectedCountry }}' === selectedCountry && 'XX' !== selectedCountry">
                    <div class="col-lg-10 offset-lg-1">
                        <div class="card">
                            <div class="card-header">
                                Select your bank in {{ $selectedCountry }}
                            </div>
                            <div class="card-body">
                                <div class="form-group row">
                                    <label for="bank_{{ $selectedCountry }}" class="col-sm-3 col-form-label">Bank ({{ $selectedCountry }})</label>
                                    <div class="col-sm-9">
                                        <select class="form-control bank-selector" name="bank_{{ $selectedCountry }}"
                                                x-model="selectedBank">
                                            <option label="{!! __('ui.no_bank_434448') !!}" value="XX" data-days="90">{!! __('ui.no_bank_434448') !!}</option>
                                            @foreach($response->getBanks() as $bank)
                                            <option label="{{ $bank->name }}"
                                                    @if($bank->name === $configuration->getEnableBankingBank())selected="selected"@endif
                                                    data-days="{{ intdiv($bank->maximumConsentValidity, 86400) }}"
                                                    value="{{ $bank->name }}">{{ $bank->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif($flow === 'nordigen')
                {{-- GoCardless: all countries with banks pre-loaded --}}
                @foreach($response as $country)
                <div class="row mt-3 bank-box" x-show="'{{ $country->code }}' === selectedCountry && 'XX' !== selectedCountry">
                    <div class="col-lg-10 offset-lg-1">
                        <div class="card">
                            <div class="card-header">
                                Select your bank in {{ $country->code }}
                            </div>
                            <div class="card-body">
                                <div class="form-group row">
                                    <label for="bank_{{ $country->code }}" class="col-sm-3 col-form-label">Bank
                                        ({{ $country->code }})</label>
                                    <div class="col-sm-9">
                                        <select class="form-control bank-selector" name="bank_{{ $country->code }}"
                                                x-model="selectedBank">
                                            <option label="{!! __('ui.no_bank_434448') !!}" value="XX" data-days="0">{!! __('ui.no_bank_434448') !!}</option>
                                            @foreach($country->banks as $bank)
                                            <option label="{{ $bank->name }}"
                                                    @if($bank->id === $configuration->getNordigenBank())selected="selected"@endif
                                                    data-days="{{ $bank->transactionTotalDays }}"
                                                    value="{{ $bank->id }}">{{ $bank->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <p class="mt-3 text-info bank-selected" style="display: none;">Imports from this bank
                                    go no further back than <strong class="days">XX</strong> {!! __('ui.days_44fdec') !!}.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            @endif

            <div class="row mt-3 bank-box" x-show="'XX' === selectedCountry">
                <div class="col-lg-10 offset-lg-1">
                    <div class="card">
                        <div class="card-header">
                            {!! __('ui.select_a_bank_67aca8') !!}
                        </div>
                        <div class="card-body">
                            <small class="form-text text-muted">
                                {!! __('ui.please_select_a_country_first_cd68fd') !!}
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-3 bank-selected" x-show="'XX' !== selectedCountry && '' !== selectedBank && 'XX' !== selectedBank">
                <div class="col-lg-10 offset-lg-1">
                    <div class="card">
                        <div class="card-header">
                            {!! __('ui.number_of_days_the_connection_is_valid_f4c1b5') !!}
                        </div>
                        <div class="card-body">
                            <div class="form-group row">
                                <label for="days" class="col-sm-3 col-form-label">
                                    {!! __('ui.number_of_days_the_connection_is_valid_f4c1b5') !!}
                                </label>
                                <div class="col-sm-9">
                                    @if($flow === 'eb')
                                    <input name="days" id="days-input" class="form-control" step="1" min="1" type="number"
                                           value="90" readonly/>
                                    <small class="form-text text-muted">
                                        {!! __('ui.session_validity_is_determined_by_the_selected_ban_580ba8') !!}
                                    </small>
                                    @else
                                    <input name="days" id="days-input" class="form-control" step="1" min="1" type="number"
                                           value="{{ $configuration->getNordigenMaxDays() }}"/>
                                    <small class="form-text text-muted">
                                        {!! __('ui.the_connection_to_your_bank_can_be_recycled_for_th_82296a') !!}
                                        in the import configuration file. Keep in mind most banks don't support more than 90 {!! __('ui.days_44fdec') !!}.
                                    </small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="row mt-3 submit-button" x-show="'XX' !== selectedCountry && '' !== selectedBank && 'XX' !== selectedBank">
                <div class="col-lg-10 offset-lg-1">
                    <div class="card">

                        <div class="card-header">
                            {!! __('ui.submit_877f4e') !!}
                        </div>
                        <div class="card-body">
                            <button type="submit" class="float-end btn btn-primary">{!! __('ui.submit_rarr_145440') !!}</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <div class="row mt-3">
            <div class="col-lg-10 offset-lg-1">
                <div class="card">
                    <div class="card-body">
                        <div class="btn-group btn-group-sm">
                            @if($flow === 'eb')
                            <a href="{{ route('authenticate-flow.index', ['eb']) }}" class="btn btn-secondary"><span
                                    class="fas fa-arrow-left"></span> {!! __('ui.go_back_to_authentication_70c492') !!}</a>
                            @else
                            <a href="{{ route('new-import.index', [$identifier]) }}" class="btn btn-secondary"><span
                                    class="fas fa-arrow-left"></span> {!! __('ui.go_back_to_upload_70a0da') !!}</a>
                            @endif
                            <a href="{{ route('flush') }}" class="btn btn-danger text-white btn-sm"><span
                                    class="fas fa-redo-alt"></span> {!! __('ui.start_over_129b76') !!}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('scripts')
    @vite(['src/pages/selection/bank-selection.js'])
@endsection
