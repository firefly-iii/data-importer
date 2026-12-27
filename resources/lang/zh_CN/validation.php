<?php
/*
 * validation.php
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

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted'             => ':attribute 必须接受。',
    'active_url'           => ':attribute 不是有效的网址。',
    'after'                => ':attribute 必须是 :date 之后的日期。',
    'after_or_equal'       => ':attribute 必须是 :date 当天或之后的日期。',
    'alpha'                => ':attribute 只能包含字母。',
    'alpha_dash'           => ':attribute 只能包含字母、数字、连字符和下划线。',
    'alpha_num'            => ':attribute 只能包含字母和数字。',
    'array'                => ':attribute 必须是数组。',
    'before'               => ':attribute 必须是 :date 之前的日期。',
    'before_or_equal'      => ':attribute 必须是 :date 当天或之前的日期。',
    'between'              => [
        'numeric' => ':attribute 必须在 :min 和 :max 之间。',
        'file'    => ':attribute 必须在 :min 到 :max KB 之间。',
        'string'  => ':attribute 必须在 :min 到 :max 个字符之间。',
        'array'   => ':attribute 必须有 :min 到 :max 项。',
    ],
    'boolean'              => ':attribute 必须为 true 或 false。',
    'confirmed'            => ':attribute 的确认值不匹配。',
    'date'                 => ':attribute 不是有效的日期。',
    'date_equals'          => ':attribute 必须是与 :date 相同的日期。',
    'date_format'          => ':attribute 的格式与 :format 不符。',
    'different'            => ':attribute 与 :other 必须不同。',
    'digits'               => ':attribute 必须为 :digits 位数字。',
    'digits_between'       => ':attribute 必须在 :min 到 :max 位数字之间。',
    'dimensions'           => ':attribute 的图片尺寸无效。',
    'distinct'             => ':attribute 存在重复值。',
    'email'                => ':attribute 必须是有效的邮箱地址。',
    'ends_with'            => ':attribute 必须以以下之一结尾：:values',
    'exists'               => '所选的 :attribute 无效。',
    'file'                 => ':attribute 必须是文件。',
    'filled'               => ':attribute 不能为空。',
    'gt'                   => [
        'numeric' => ':attribute 必须大于 :value。',
        'file'    => ':attribute 必须大于 :value KB。',
        'string'  => ':attribute 必须超过 :value 个字符。',
        'array'   => ':attribute 必须多于 :value 项。',
    ],
    'gte'                  => [
        'numeric' => ':attribute 必须大于或等于 :value。',
        'file'    => ':attribute 必须大于或等于 :value KB。',
        'string'  => ':attribute 必须不少于 :value 个字符。',
        'array'   => ':attribute 必须有 :value 项或更多。',
    ],
    'image'                => ':attribute 必须是图片。',
    'in'                   => '所选的 :attribute 无效。',
    'in_array'             => ':attribute 不在 :other 中。',
    'integer'              => ':attribute 必须是整数。',
    'ip'                   => ':attribute 必须是有效的 IP 地址。',
    'ipv4'                 => ':attribute 必须是有效的 IPv4 地址。',
    'ipv6'                 => ':attribute 必须是有效的 IPv6 地址。',
    'json'                 => ':attribute 必须是有效的 JSON 字符串。',
    'lt'                   => [
        'numeric' => ':attribute 必须小于 :value。',
        'file'    => ':attribute 必须小于 :value KB。',
        'string'  => ':attribute 必须少于 :value 个字符。',
        'array'   => ':attribute 必须少于 :value 项。',
    ],
    'lte'                  => [
        'numeric' => ':attribute 必须小于或等于 :value。',
        'file'    => ':attribute 必须小于或等于 :value KB。',
        'string'  => ':attribute 必须不超过 :value 个字符。',
        'array'   => ':attribute 不得超过 :value 项。',
    ],
    'max'                  => [
        'numeric' => ':attribute 不得大于 :max。',
        'file'    => ':attribute 不得大于 :max KB。',
        'string'  => ':attribute 不得超过 :max 个字符。',
        'array'   => ':attribute 不得多于 :max 项。',
    ],
    'mimes'                => ':attribute 必须是以下文件类型：:values。',
    'mimetypes'            => ':attribute 必须是以下文件类型：:values。',
    'min'                  => [
        'numeric' => ':attribute 至少为 :min。',
        'file'    => ':attribute 至少为 :min KB。',
        'string'  => ':attribute 至少为 :min 个字符。',
        'array'   => ':attribute 至少有 :min 项。',
    ],
    'not_in'               => '所选的 :attribute 无效。',
    'not_regex'            => ':attribute 格式无效。',
    'numeric'              => ':attribute 必须是数字。',
    'present'              => ':attribute 字段必须存在。',
    'regex'                => ':attribute 格式无效。',
    'required'             => ':attribute 为必填项。',
    'required_if'          => '当 :other 为 :value 时，:attribute 为必填项。',
    'required_unless'      => '除非 :other 为 :values，否则 :attribute 为必填项。',
    'required_with'        => '当存在 :values 时，:attribute 为必填项。',
    'required_with_all'    => '当存在 :values 时，:attribute 为必填项。',
    'required_without'     => '当不存在 :values 时，:attribute 为必填项。',
    'required_without_all' => '当 :values 均不存在时，:attribute 为必填项。',
    'same'                 => ':attribute 与 :other 必须一致。',
    'size'                 => [
        'numeric' => ':attribute 必须为 :size。',
        'file'    => ':attribute 必须为 :size KB。',
        'string'  => ':attribute 必须为 :size 个字符。',
        'array'   => ':attribute 必须包含 :size 项。',
    ],
    'starts_with'          => ':attribute 必须以以下之一开头：:values',
    'string'               => ':attribute 必须是字符串。',
    'timezone'             => ':attribute 必须是有效的时区。',
    'unique'               => ':attribute 已被使用。',
    'uploaded'             => ':attribute 上传失败。',
    'url'                  => ':attribute 格式无效。',
    'uuid'                 => ':attribute 必须是有效的 UUID。',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
    */

    'attributes' => [],

];
