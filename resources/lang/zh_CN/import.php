<?php

/*
 * import.php
 * Copyright (c) 2025 james@firefly-iii.org
 *
 * This file is part of Firefly III (https://github.com/firefly-iii).
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as
 * published by the Free Software Foundation, either version 3 of the
 * License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

declare(strict_types=1);

return [

    'roles_defined_warning' => '您似乎已为此导入任务定义过列角色。如果更改以下设置，数据映射可能会变得不准确。',

    // labels for authentication
    'label_nordigen_identifier'       => 'GoCardless 标识符',
    'label_nordigen_key'              => 'GoCardless 密钥',
    'placeholder_nordigen_identifier' => 'GoCardless 标识符',
    'placeholder_nordigen_key'        => 'GoCardless 密钥',
    'help_nordigen_identifier'        => '请输入您的 GoCardless 标识符',
    'help_nordigen_key'               => '请输入您的 GoCardless 密钥',

    'label_lunchflow_api_key'       => 'Lunch Flow API 密钥',
    'placeholder_lunchflow_api_key' => 'Lunch Flow API 密钥',
    'help_lunchflow_api_key'        => '请输入您的 Lunch Flow API 密钥',

    // sophtron auth
    'label_sophtron_user_id' => 'Sophtron 用户 ID',
    'label_sophtron_access_key' => 'Sophtron 访问密钥',
    'help_sophtron_user_id' => '可在 Sophtron API 设置中找到此值',
    'placeholder_sophtron_user_id' => 'Sophtron 用户 ID',
    'placeholder_sophtron_access_key' => 'Sophtron 访问密钥',
    'help_sophtron_access_key' => '可在 Sophtron API 设置中找到此值',

    'label_spectre_app_id'          => 'Spectre / Salt Edge 应用 ID',
    'label_spectre_secret'          => 'Spectre / Salt Edge 密钥',
    'placeholder_spectre_app_id'    => 'Spectre / Salt Edge 应用 ID',
    'placeholder_spectre_secret'    => 'Spectre / Salt Edge 密钥',
    'help_spectre_app_id'           => '请输入您的 Spectre / Salt Edge 应用 ID',
    'help_spectre_secret'           => '请输入您的 Spectre / Salt Edge 密钥',

    // Enable Banking auth
    'label_eb_app_id'               => 'Enable Banking 应用 ID',
    'placeholder_eb_app_id'         => 'Enable Banking 应用 ID',
    'help_eb_app_id'                => '请输入您的 Enable Banking 应用 ID',
    'label_eb_private_key'          => 'Enable Banking 私钥',
    'placeholder_eb_private_key'    => 'Enable Banking 私钥（PEM 格式）',
    'help_eb_private_key'           => '请粘贴 PEM 格式的 Enable Banking 私钥',

    'label_akahu_app_id_token'      => '应用 ID 令牌',
    'label_akahu_user_access_token' => '用户访问令牌',

    // column roles for CSV import:
    'column__ignore'                => '（忽略此列）',
    'column_account-iban'           => '资产账户（IBAN）',
    'column_account-id'             => '资产账户 ID（与 Firefly III 匹配）',
    'column_account-name'           => '资产账户（名称）',
    'column_account-bic'            => '资产账户（BIC）',
    'column_amount'                 => '金额',
    'column_amount_foreign'         => '金额（外币）',
    'column_amount_debit'           => '金额（借方列）',
    'column_amount_credit'          => '金额（贷方列）',
    'column_amount_negated'         => '金额（取反列）',
    'column_amount-comma-separated' => '金额（逗号作小数点）',
    'column_bill-id'                => '账单 ID（与 Firefly III 匹配）',
    'column_bill-name'              => '账单名称',
    'column_budget-id'              => '预算 ID（与 Firefly III 匹配）',
    'column_budget-name'            => '预算名称',
    'column_category-id'            => '类别 ID（与 Firefly III 匹配）',
    'column_category-name'          => '类别名称',
    'column_currency-code'          => '货币代码（ISO 4217）',
    'column_foreign-currency-code'  => '外币代码（ISO 4217）',
    'column_currency-id'            => '货币 ID（与 Firefly III 匹配）',
    'column_currency-name'          => '货币名称（与 Firefly III 匹配）',
    'column_currency-symbol'        => '货币符号（与 Firefly III 匹配）',
    'column_date_interest'          => '日期（计息日期）',
    'column_date_book'              => '日期（入账日期）',
    'column_date_process'           => '日期（交易处理日期）',
    'column_date_transaction'       => '日期（主要交易日期）',
    'column_date_due'               => '日期（到期日）',
    'column_date_payment'           => '日期（付款日期）',
    'column_date_invoice'           => '日期（发票日期）',
    'column_description'            => '描述',
    'column_opposing-iban'          => '对方账户（IBAN）',
    'column_opposing-bic'           => '对方账户（BIC）',
    'column_opposing-id'            => '对方账户 ID（与 Firefly III 匹配）',
    'column_external-id'            => '外部 ID',
    'column_external-url'           => '外部链接',
    'column_opposing-name'          => '对方账户（名称）',
    'column_rabo-debit-credit'      => 'Rabobank 专用借/贷标识',
    'column_ing-debit-credit'       => 'ING 专用借/贷标识',
    'column_generic-debit-credit'   => '银行借/贷标识',
    'column_sepa_ct_id'             => 'SEPA 端到端标识符',
    'column_sepa_ct_op'             => 'SEPA 对方账户标识符',
    'column_sepa_db'                => 'SEPA 委托标识符',
    'column_sepa_cc'                => 'SEPA 清算代码',
    'column_sepa_ci'                => 'SEPA 债权人标识符',
    'column_sepa_ep'                => 'SEPA 外部用途',
    'column_sepa_country'           => 'SEPA 国家代码',
    'column_sepa_batch_id'          => 'SEPA 批次 ID',
    'column_tags-comma'             => '标签（逗号分隔）',
    'column_tags-space'             => '标签（空格分隔）',
    'column_account-number'         => '资产账户（账号）',
    'column_opposing-number'        => '对方账户（账号）',
    'column_note'                   => '备注',
    'column_internal_reference'     => '内部参考号',

    // pseudo identifiers for identifier-based deduplication:
    'pseudo_identifier_label'       => '标识符',
    'pseudo_identifier_badge'       => '伪标识符',
    'pseudo_identifier_combines'    => '组合列：',
    'pseudo_identifier_locked_to'   => '此伪标识符已锁定至',
    'pseudo_identifier_used_in'     => '用于伪标识符',

    'account_types_asset'           => '资产账户',
    'account_types_liabilities'     => '负债账户',
    'account_types_revenue'         => '收入账户',
    'account_types_expense'         => '支出账户',
    'account_types_cash'            => '现金账户',
];
