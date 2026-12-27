@extends('layout.v2')
@section('content')
    <div class="container">
        <div class="row mt-4">
            <div class="col-lg-10 offset-lg-1">
                <h1>Firefly III Data Import Tool,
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
                        {!! __('ui.authenticate_with_firefly_iii_602fcc') !!}
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            Welcome! This tool will help you import data in{!! __('ui.to_firefly_iii_788238') !!}
                        </p>
                        <p>
                            This tool is sparsely documented, you can find all the details you need
                            in the <a href="https://docs.firefly-iii.org/" target="_blank">
                                {!! __('ui.documentation_558762') !!}</a>. {!! __('ui.any_links_you_c7af03') !!} {!! __('ui.see_to_the_6a4b5c') !!} docs will open in a new {!! __('ui.window_or_tab_5b47df') !!}
                        </p>
                        <p class="card-text">
                            @if('' !== (string)$baseUrl)
                                In order to get access to your Firefly III installation at <a
                                href="{{ $baseUrl }}">{{ $baseUrl }}</a>
                                @if('' !== (string)$vanityUrl)
                                    (<a href="{{ $vanityUrl }}">{{ $vanityUrl }}</a>)
                                @endif
                                , you will need to submit a valid Client ID.
                                @if('' === (string)$vanityUrl)
                                    If this link does not work, perhaps you must set the <code>VANITY_URL</code> environment variable.
                                @endif
                            @else
                                In order to get access to your Firefly III installation, you will need to submit a valid Client ID.
                            @endif
                        </p>
                        <p>
                            If you don't have one, you must create one in "Remote access and tokens" under options.
                            @if('' !== (string)$baseUrl && '' === (string)$vanityUrl)
                                Here's a <a href="{{ $baseUrl }}/profile/oauth">link</a>.
                            @endif
                            @if('' !== (string)$vanityUrl)
                                Here's a <a href="{{ $vanityUrl }}/profile/oauth">link</a>
                            @endif
                            Make sure you <em>uncheck</em> the checkbox under "Keep a secret?".
                            @if('' === (string)$vanityUrl)
                                If this link does not work, perhaps you must set the <code>VANITY_URL</code> environment variable.
                            @endif
                        </p>
                        <p>
                            The callback URL for this installation is<br> <code>{{ route('token.callback') }}</code>
                        </p>
                        @foreach($errors->all() as $error)
                            <p class="text-danger">{{ $error }}</p>
                        @endforeach

                        <form action="{{ route('token.submitClientId') }}" method="POST">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}"/>
                            @if('' === (string)$baseUrl)
                                <div class="form-group mb-3">
                                    <label for="input_base_url">Firefly III URL</label>
                                    <input type="url" placeholder="https://" value="{{ $baseUrl }}" class="form-control" id="input_base_url" autocomplete="off" name="base_url">
                                    @if($errors->has('base_url'))
                                        <span class="text-danger">{{ $errors->first('base_url') }}</span>
                                    @endif
                                    @if(session()->has('secure_url'))
                                        <span class="text-danger">{{ session()->get('secure_url') }}</span>
                                    @endif
                                </div>
                            @endif
                            <div class="form-group mb-3">
                                <label for="input_client_id">Client ID</label>
                                <input type="text" class="form-control" id="input_client_id" autocomplete="off" name="client_id" value="{{ $clientId }}">
                                @if($errors->has('client_id'))
                                    <span class="text-danger">{{ $errors->first('client_id') }}</span>
                                @endif
                            </div>
                            <input type="submit" name="submit" value="Submit" class="float-end text-white btn btn-success"/>
                        </form>

                    </div>
                </div>
                <div class="card mt-3">
                    <div class="card-body">
                        <p>
                            <a class="btn btn-danger text-white btn-sm" href="{{ route('flush') }}" data-bs-toggle="tooltip"
                               data-bs-placement="top" title="{!! __('ui.this_button_resets_your_progress_f21614') !!}">{!! __('ui.start_over_129b76') !!}</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
