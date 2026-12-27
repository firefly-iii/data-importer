<?php

/*
 * specifics.php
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
    // specifics:
    'ing_name'         => '荷兰 ING 银行',
    'ing_descr'        => '优化 ING 导出文件中的交易描述',
    'sns_name'         => '荷兰 SNS / Volksbank',
    'sns_descr'        => '去除 SNS / Volksbank 导出文件中的引号',
    'abn_name'         => '荷兰 ABN AMRO 银行',
    'abn_descr'        => '修复 ABN AMRO 文件可能存在的问题',
    'rabo_name'        => '荷兰 Rabobank 银行',
    'rabo_descr'       => '修复 Rabobank 文件可能存在的问题',
    'pres_name'        => '加拿大 President\'s Choice Financial',
    'pres_descr'       => '修复 PC 文件可能存在的问题',
    'belfius_name'     => '比利时 Belfius 银行',
    'belfius_descr'    => '修复 Belfius 文件可能存在的问题',
    'ingbelgium_name'  => '比利时 ING 银行',
    'ingbelgium_descr' => '修复比利时 ING 文件可能存在的问题',
    'hash_name'        => '追加指纹列',
    'hash_descr'       => '增加一列每行唯一的交易指纹，便于识别重复交易',
];
