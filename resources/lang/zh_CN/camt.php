<?php

/*
 * camt.php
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
    // level info
    'level_A' => '分组头',
    'level_B' => '对账单',
    'level_C' => '记账记录',
    'level_D' => '记账明细',

    // level explanation
    'explain_A' => '此 camt.053 文件中所有交易的全局信息。',
    'explain_B' => '账户信息。一个文件中可包含的对账单数量取决于所采用的实现标准，部分银行只允许每个文件包含一份对账单。',
    'explain_C' => '每条记账记录的信息。一条记账记录可能包含多笔交易。如果选择不拆分组合记账记录，则无法为下一层级指定角色。',
    'explain_D' => '记账记录内每笔交易的信息，每条记账记录包含一条或多条明细。',
    'explain_D_dropped' => '根据当前所选的「如何处理 D 层级数据」配置，D 层级的明细不会被采用。',

    // field description for camt.053 import:
    'field_messageId'                                                                      => '报文 ID',
    'field_messageCreationDate'                                                            => '创建日期',
    //'field_messagePageNr'                                                                  => '页码',
    'field_statementId'                                                                    => '对账单 ID',
    'field_statementAccountIban'                                                           => '对账单账户 IBAN',
    'field_statementAccountNumber'                                                         => '对账单账号',
    'field_statementCreationDate'                                                          => '对账单创建日期',
    'field_entryDate'                                                                      => '记账日期',
    'field_entryAccountServicerReference'                                                  => '账户服务机构参考号',
    'field_entryAccountServicerReference_description'                                      => '通常为公开的「参考」编号',
    'field_entryReference'                                                                 => '参考号',
    'field_entryAdditionalInfo'                                                            => '附加信息',
    'field_entryAmount'                                                                    => '金额',
    'field_entryAmountCurrency'                                                            => '货币代码',
    'field_entryValueDate'                                                                 => '起息日（计息日期）',
    'field_entryBookingDate'                                                               => '入账日期',
    'section_Btc'                                                                          => '银行交易代码',
    'section_opposingPart'                                                                 => '对方信息',
    'field_entryBtcDomainCode'                                                             => '领域代码',
    'field_entryBtcFamilyCode'                                                             => '族代码',
    'field_entryBtcSubFamilyCode'                                                          => '子族代码',
    'field_entryDetailBtcDomainCode'                                                             => '领域代码',
    'field_entryDetailBtcFamilyCode'                                                       => '族代码',
    'field_entryDetailBtcSubFamilyCode'                                                    => '子族代码',
    'field_entryDetailOpposingAccountIban'                                                 => '对方账户 IBAN',
    'field_entryDetailOpposingAccountNumber'                                               => '对方账号',
    'field_entryDetailOpposingName'                                                        => '对方名称',
    'field_entryDetailAmount'                                                              => '金额',
    'field_entryDetailAmountCurrency'                                                      => '货币代码',
    'section_transaction'                                                                  => '交易',
    'field_entryDetailAccountServicerReference'                                            => '账户服务机构参考号',
    'field_entryDetailEndToEndId'                                                          => '端到端标识符',
    'field_entryDetailUuidEndToEndReference'                                               => 'UUID 端到端标识符',
    'field_entryDetailRemittanceInformationUnstructuredBlockMessage'                       => '非结构化附言',
    'field_entryDetailRemittanceInformationStructuredBlockAdditionalRemittanceInformation' => '结构化附言',
    'field_entryDetailPaymentProcessorName' => '支付处理方名称',

    // explanations
    'field_statementCreationDate_description' => '此日期可能是文件的创建日期，而非交易日期。',
    'field_statementAccountIban_description'                                               => '若未匹配到账户，将使用默认账户。',

];
