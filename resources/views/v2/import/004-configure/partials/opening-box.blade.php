<div class="row mt-3">
    <div class="col-lg-10 offset-lg-1">
        <div class="card">
            <div class="card-header">
                {{ $subTitle }}
            </div>
            <div class="card-body">
                @if('file' === $flow)
                    <p>
                        @if('camt' === $configuration->getContentType())
                            Even though camt.{{ $camtType }} is a defined standard, you might want to customize. Some of the most important settings are below.
                            {!! __('ui.they_apply_to_all_records_in_the_uploaded_files_if_eb783d') !!}
                            {!! __('ui.you_won_t_find_anything_at_3f52c1') !!} <a
                                href="https://docs.firefly-iii.org/how-to/data-importer/import/csv/"
                                target="_blank">
                                this page.</a> right now.
                        @endif
                        @if('csv' === $configuration->getContentType())
                            {!! __('ui.importable_files_come_in_many_shapes_and_forms_som_3ffdab') !!}
                            {!! __('ui.they_apply_to_all_lines_in_the_file_if_you_would_l_00e16d') !!} <a
                                href="https://docs.firefly-iii.org/how-to/data-importer/import/csv/"
                                target="_blank">
                                {!! __('ui.check_out_the_documentation_for_this_page_1e7af6') !!}</a>
                        @endif
                    </p>
                @endif
                @if('nordigen' === $flow || 'spectre' === $flow || 'lunchflow' === $flow)
                    <p>
                        Your
                        @if('nordigen' === $flow)
                            GoCardless
                        @endif
                        @if('lunchflow' === $flow)
                            Lunch Flow
                        @endif
                        @if('spectre' === $flow)
                            Spectre
                        @endif
                        import can be configured and fine-tuned.
                        <a href="https://docs.firefly-iii.org/how-to/data-importer/import/gocardless/"
                           target="_blank">Check
                            out {!! __('ui.the_documentation_c9f604') !!} for this page.</a>
                    </p>
                @endif
                @if('simplefin' === $flow)
                    <p>
                        Configure how your SimpleFIN accounts will be mapped to Firefly III accounts.
                        You can map existing accounts or create new ones during import.
                        Accounts marked for import will have their transactions synchronized based on your date range settings.
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>
