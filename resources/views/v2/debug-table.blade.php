<table>
    <tr>
        <th colspan="2">{!! __('ui.system_information_956d4d') !!}</th>
    </tr>
    <tr>
        <th>{!! __('ui.item_7d74f3') !!}</th>
        <th>{!! __('ui.value_689202') !!}</th>
    </tr>
    <tr>
        <td>{!! __('ui.version_34b6cd') !!}</td>
        <td>{{ config('importer.version') }}</td>
    </tr>
    @if($system['is_docker'])
        <tr>
            <td>{!! __('ui.build_c74c1f') !!}</td>
            <td><span>#</span>{{ $system['build'] }}, base <span>#</span>{{ $system['base_build'] }}</td>
        </tr>
    @endif
    <tr>
        <td>{!! __('ui.system_a45da9') !!}</td>
        <td>PHP {{ $system['php_version'] }}, {{ $system['php_os'] }}, {{ $system['interface'] }}</td>
    </tr>
</table>

<table>
    <tr>
        <th colspan="2">{!! __('ui.app_information_e9b0a7') !!}</th>
    </tr>
    <tr>
        <th>{!! __('ui.item_7d74f3') !!}</th>
        <th>{!! __('ui.value_689202') !!}</th>
    </tr>
    <tr>
        <td>{!! __('ui.timezone_236df5') !!}</td>
        <td>{{ config('app.timezone') }}, [BrowserTZ]</td>
    </tr>
    <tr>
        <td>{!! __('ui.environment_0ba29c') !!}</td>
        <td>{{ config('app.env') }}</td>
    </tr>
    <tr>
        <td>{!! __('ui.debug_mode_ec3028') !!}</td>
        <td>{{ $app['debug'] }}, cache '{{ config('cache.default') }}'</td>
    </tr>
    <tr>
        <td>{!! __('ui.log_level_e5114c') !!}</td>
        <td>{{ config('logging.level') }}, {{ config('logging.default') }}</td>
    </tr>
    <tr>
        <td>{!! __('ui.display_errors_500aa8') !!}</td>
        <td>{{ $app['display_errors'] }}, {{ $app['reporting'] }}</td>
    </tr>
    <tr>
        <td>{!! __('ui.bcscale_619131') !!}</td>
        <td>{{ $app['bcscale'] }}</td>
    </tr>
    <tr>
        <td>{!! __('ui.trusted_proxies_d6d46c') !!}</td>
        <td>{{ config('importer.trusted_proxies') }}</td>
    </tr>
</table>
<table>
    <tr>
        <th colspan="2">{!! __('ui.user_information_38d1b0') !!}</th>
    </tr>
    <tr>
        <th>{!! __('ui.item_7d74f3') !!}</th>
        <th>{!! __('ui.value_689202') !!}</th>
    </tr>
    <tr>
        <td>
            {!! __('ui.user_agent_881e9a') !!}
        </td>
        <td>
            {{ $user['user_agent'] }}
        </td>
    </tr>
</table>
