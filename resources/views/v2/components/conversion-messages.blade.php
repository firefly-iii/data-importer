<div x-show="showJobMessages()">
    <div x-show="Object.values(messages.errors).length > 0">
        <strong class="text-danger">{!! __('ui.error_s_from_the_import_process_536ef9') !!}</strong>
        <ul>
            <template x-for="(messageList, index) in messages.errors" :key="index">
                <li>
                    {!! __('ui.line_f11be4') !!}<span x-text="index"></span>:
                    <template x-if="messageList.length === 1">
                        <template x-for="message in messageList">
                            <span x-html="message"></span>
                        </template>
                    </template>
                    <template x-if="messageList.length > 1">
                    <ol>
                        <template x-for="message in messageList">
                            <li x-html="message"></li>
                        </template>
                    </ol>
                    </template>
                </li>
            </template>
        </ul>
    </div>

    <div x-show="Object.values(messages.warnings).length > 0">
        <strong class="text-warning">{!! __('ui.warning_s_from_the_import_process_c4d279') !!}</strong>
        <ul>
            <template x-for="(messageList, index) in messages.warnings" :key="index">
                <li>
                    {!! __('ui.line_f11be4') !!}<span x-text="index"></span>:
                    <template x-if="messageList.length === 1">
                        <template x-for="message in messageList">
                            <span x-html="message"></span>
                        </template>
                    </template>
                    <template x-if="messageList.length > 1">
                        <ol>
                            <template x-for="message in messageList">
                                <li x-html="message"></li>
                            </template>
                        </ol>
                    </template>
                </li>
            </template>
        </ul>
    </div>


    <div x-show="Object.values(messages.messages).length > 0">
        <strong class="text-info">{!! __('ui.message_s_from_the_import_process_bea488') !!}</strong>
        <ul>
            <template x-for="(messageList, index) in messages.messages" :key="index">
                <li>
                    {!! __('ui.line_f11be4') !!}<span x-text="index"></span>:
                    <template x-if="messageList.length === 1">
                        <template x-for="message in messageList">
                            <span x-html="message"></span>
                        </template>
                    </template>
                    <template x-if="messageList.length > 1">
                        <ol>
                            <template x-for="message in messageList">
                                <li x-html="message"></li>
                            </template>
                        </ol>
                    </template>
                </li>
            </template>
        </ul>
    </div>
</div>

