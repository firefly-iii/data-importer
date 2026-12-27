<html>
<head>
    <title>{!! __('ui.firefly_iii_data_importer_debug_2f3fa7') !!}</title>
</head>
<body>

<p style="font-family:Arial, Arial, Helvetica, sans-serif;font-size:12pt;width:600px;">
    {!! __('ui.firefly_iii_data_importer_debug_page_93b2e0') !!}
</p>
<p style="font-family:Arial, Arial, Helvetica, sans-serif;font-size:12pt;width:800px;">
    {!! __('ui.copy_and_paste_the_content_of_this_textarea_in_you_7401e7') !!} <strong>{!! __('ui.please_do_not_add_quotes_or_backticks_it_breaks_th_6970f0') !!}</strong>
</p>
<textarea rows="30" cols="100" name="debug_info" id="debug_info" style="font-family:Menlo, Monaco, Consolas, monospace;font-size:8pt;">
Debug information generated at {{ $now }} for Firefly III Data Importer version **{{ config('importer.version') }}**.

{{ $table }}
</textarea>
<script type="text/javascript">
    var textArea = document.getElementById('debug_info');
    var text = textArea.value;
    var timeZone = Intl.DateTimeFormat().resolvedOptions().timeZone;
    text = text.replace('[BrowserTZ]', timeZone);
    textArea.value = text;
</script>

<p style="font-family:Arial, Arial, Helvetica, sans-serif;font-size:12pt;width:600px;color:#a00;">
    <a href="{{ route('index') }}">Back to index</a>
</p>

<p style="font-family:Arial, Arial, Helvetica, sans-serif;font-size:12pt;width:600px;color:#a00;">
    <a href="{{ route('index') }}">Back to index</a>
</p>

</body>
</html>
