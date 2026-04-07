import '../../styles/common/datatables.scss';

import 'bootstrap';
import DataTable from 'datatables.net-bs5';

const tableElement = document.querySelector('#currency-dt');

if (tableElement) {
    const dataTable = new DataTable(tableElement, {
        ajax: tableElement.dataset.sourceUrl,
        dom: "<'dt-toolbar d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3'l f>t<'dt-footer d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3'i p>",
        processing: true,
        serverSide: true,
        language: {
            url: tableElement.dataset.languageUrl,
        },
        columns: [
            {data: 'name', title: tableElement.dataset.nameLabel},
            {data: 'code', title: tableElement.dataset.codeLabel},
            {
                data: 'value',
                title: tableElement.dataset.valueLabel,
                render: (value) => value === null ? '' : `${value} PLN`,
            },
            {
                data: 'id',
                title: tableElement.dataset.actionsLabel,
                orderable: false,
                searchable: false,
                width: '1%',
                className: 'dt-actions',
                defaultContent: '',
                render: (id) => `
                    <div class="d-inline-flex gap-2">
                        <a href="${tableElement.dataset.viewUrl.replace('__ID__', id)}" class="btn btn-secondary btn-sm dt-action-button" aria-label="${tableElement.dataset.viewLabel}" title="${tableElement.dataset.viewLabel}">
                            <span class="zmdi zmdi-eye" aria-hidden="true"></span>
                        </a>
                        <a href="${tableElement.dataset.editUrl.replace('__ID__', id)}" class="btn btn-primary btn-sm dt-action-button" aria-label="${tableElement.dataset.editLabel}" title="${tableElement.dataset.editLabel}">
                            <span class="zmdi zmdi-edit" aria-hidden="true"></span>
                        </a>
                        <a href="#" class="btn btn-danger btn-sm dt-action-button" data-action="delete" data-id="${id}" aria-label="${tableElement.dataset.deleteLabel}" title="${tableElement.dataset.deleteLabel}">
                            <span class="zmdi zmdi-delete" aria-hidden="true"></span>
                        </a>
                    </div>
                `,
            },
        ],
    });

    tableElement.addEventListener('click', async (event) => {
        const link = event.target.closest('a[data-action="delete"]');
        if (!link) {
            return;
        }

        event.preventDefault();

        const response = await fetch(
            tableElement.dataset.deleteUrl.replace('__ID__', link.dataset.id),
            {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                },
            },
        );

        if (response.ok) {
            dataTable.ajax.reload(null, false);
        }
    });
}
