import '../../../styles/common/datatables.scss';

import 'bootstrap';
import DataTable from 'datatables.net-bs5';

const tableElement = document.querySelector('#currency-nbp-dt');

if (tableElement) {
    new DataTable(tableElement, {
        ajax: tableElement.dataset.sourceUrl,
        dom: "<'dt-toolbar d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3'l f>t<'dt-footer d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3'i p>",
        language: {
            url: tableElement.dataset.languageUrl,
        },
        columns: [
            {data: 'currency', title: tableElement.dataset.nameLabel},
            {data: 'code', title: tableElement.dataset.codeLabel},
            {
                data: 'mid',
                title: tableElement.dataset.valueLabel,
                render: (value) => value === null ? '' : `${value} PLN`,
            },
            {
                data: 'code',
                title: tableElement.dataset.actionsLabel,
                orderable: false,
                searchable: false,
                width: '1%',
                className: 'dt-actions',
                render: (code) => `
                    <div class="d-inline-flex gap-2">
                        <a href="${tableElement.dataset.addUrl.replace('__CODE__', code)}" class="btn btn-primary btn-sm dt-action-button" aria-label="${tableElement.dataset.addLabel}" title="${tableElement.dataset.addLabel}">
                            <span class="zmdi zmdi-plus" aria-hidden="true"></span>
                        </a>
                    </div>
                `,
            },
        ],
    });
}
