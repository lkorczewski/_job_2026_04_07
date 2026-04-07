<?php

declare(strict_types=1);

namespace App\Enum;

enum Route: string
{
    case DASHBOARD = 'dashboard';
    case SECURITY_LOGIN = 'security_login';
    case SECURITY_LOGOUT = 'security_logout';
    case CURRENCY_LIST = 'currency_list';
    case CURRENCY_SEARCH = 'currency_search';
    case CURRENCY_VIEW = 'currency_view';
    case CURRENCY_CREATE = 'currency_create';
    case CURRENCY_UPDATE = 'currency_update';
    case CURRENCY_DELETE = 'currency_delete';
    case CURRENCY_API_LIST = 'currency_api_list';
    case CURRENCY_API_SEARCH = 'currency_api_search';
    case CURRENCY_API_ADD = 'currency_api_add';
}
