<?php
declare(strict_types=1);
namespace ParagonIE\Ionizer\Filter\Special;

use ParagonIE\ConstantTime\Binary;
use ParagonIE\Ionizer\Filter\StringFilter;
use ParagonIE\Ionizer\InvalidDataException;

/**
 * Class CreditCardNumberFilter
 * @package ParagonIE\Ionizer\Filter\Special
 */
class CreditCardNumberFilter extends StringFilter
{
    public function __construct()
    {
        $this->addCallback(
            static fn(?string $input): ?string => $input === null ? null : self::validateCreditCardNumber($input)
        );
    }

    /**
     * Validate a credit card number, based on input length and Luhn's Algorithm
     *
     * @param string $input
     *
     * @return string
     * @throws InvalidDataException
     */
    public static function validateCreditCardNumber(string $input): string
    {
        // Strip all non-decimal characters
        $stripped = \preg_replace('/[^0-9]/', '', $input);
        $length = Binary::safeStrlen($stripped);
        if ($length < 13 || $length > 19) {
            throw new InvalidDataException('Invalid credit card number (invalid length)');
        }
        /** @var array<int, string> $split */
        $split = \str_split($stripped, 1);

        $calc = 0;
        $l = \count($split);
        for ($i = 0; $i < $l; ++$i) {
            $n = (int) ($split[$l - $i - 1]) << ($i & 1);
            if ($n > 9) {
                $n = ((int) ($n / 10)) + ($n % 10);
            }
            $calc += $n;
        }

        if ($calc % 10 !== 0) {
            throw new InvalidDataException('Invalid credit card number (Luhn)');
        }
        return $stripped;
    }
}
