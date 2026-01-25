<?php
declare(strict_types=1);

/*
 * This file is part of the Dektrium project.
 *
 * (c) Dektrium project <http://github.com/dektrium/>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace AlexeiKaDev\Yii2User\models\enums;

/**
 * Token type enum for user tokens.
 */
enum TokenType: int
{
    case CONFIRMATION = 0;
    case RECOVERY = 1;
    case CONFIRM_NEW_EMAIL = 2;
    case CONFIRM_OLD_EMAIL = 3;

    /**
     * @return int[]
     */
    public static function values(): array
    {
        return array_map(static fn(self $type): int => $type->value, self::cases());
    }
}
