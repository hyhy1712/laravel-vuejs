import Echo from '@/libs/echo.js';
import {notification} from 'ant-design-vue';
import {translate} from '@/helpers/commonHelper.js';
import {h} from 'vue';
import {authStore} from "@/stores/authStore.js";

export default function useWebsocketDataTransfer() {
    const channel = Echo.private(`data.transfer.${authStore().getUser.id}`);

    const listenFileExportEvent = () => {
        channel.listen('.file.exported', (data) => {
            notification.open({
                message: translate('modals.export.title'),
                description: h('span', [
                    `${translate('modals.export.fields.file_name')}: ${data.file_name}`,
                    h('br'),
                    h('a', {
                        href: data.file_path,
                        target: '_blank'
                    }, translate('modals.export.fields.file_path'))
                ]),
                duration: 0,
            });
        });
    };

    const listenFileImportEvent = () => {
        channel.listen('.file.imported', (data) => {
            notification.open({
                message: translate('modals.import.title'),
                description: h('span', [
                    `${translate('modals.import.messages.imported')}`,
                    h('br'),
                    `${translate('modals.import.fields.file_name')}: ${data.file_name}`,
                ]),
                duration: 0,
            });
        });
    };

    return {listenFileExportEvent, listenFileImportEvent};
}
