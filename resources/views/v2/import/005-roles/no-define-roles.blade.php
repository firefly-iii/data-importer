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
                        <p>{!! __('ui.hi_there_396199') !!}</p>
                        <p>
                            It looks like you're using import provider "{{ config(sprintf('importer.flow_titles.%s',$flow)) }}". But for this
                            import provider, it is not necessary to do this step. You should be able to move to the next step safely.
                        </p>
                        <p>
                            {!! __('ui.please_continue_to_the_5e7037') !!} <a href="TODO_FIX_ME_I_AM_BROKEN">{!! __('ui.next_step_to_start_your_new_import_08ef6d') !!}</a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection
