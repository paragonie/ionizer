<?php
declare(strict_types=1);
namespace ParagonIE\Ionizer\Test;

use ParagonIE\Ionizer\Filter\{
    BoolFilter,
    FloatFilter,
    IntArrayFilter,
    IntFilter,
    Special\CreditCardNumberFilter,
    StrictArrayFilter,
    StringArrayFilter,
    StringFilter
};
use Error;
use ParagonIE\Ionizer\InvalidDataException;
use ParagonIE\Ionizer\GeneralFilterContainer;
use ParagonIE\Ionizer\InputFilter;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use RuntimeException;

/**
 * Class FilterTest
 */
#[CoversClass(InputFilter::class)]
#[CoversClass(BoolFilter::class)]
#[CoversClass(IntFilter::class)]
#[CoversClass(FloatFilter::class)]
#[CoversClass(StringFilter::class)]
class FilterTest extends TestCase
{
    /**
     * @throws Error
     * @throws InvalidDataException
     */
    public function testBoolFilter(): void
    {
        $filter = (new GeneralFilterContainer())
            ->addFilter('test1', new BoolFilter())
            ->addFilter('test2', new BoolFilter());

        if (!($filter instanceof GeneralFilterContainer)) {
            $this->fail('Type error');
        }

        $before = [
            'test1' => 1,
            'test2' => 0
        ];
        $after = $filter($before);

        $this->assertSame(
            [
                'test1' => true,
                'test2' => false
            ],
            $after
        );

        try {
            $typeError = [
                'test1' => true,
                'test2' => []
            ];
            $filter($typeError);
            $this->fail('Expected a TypeError');
        } catch (\TypeError $ex) {
        }
    }

    /**
     * @throws Error
     * @throws InvalidDataException
     */
    public function testFloatFilter(): void
    {
        $filter = (new GeneralFilterContainer())
            ->addFilter('test1', new FloatFilter())
            ->addFilter('test2', new FloatFilter())
            ->addFilter('test3', new FloatFilter());

        if (!($filter instanceof GeneralFilterContainer)) {
            $this->fail('Type error');
        }

        $before = [
            'test1' => '22.7',
            'test2' => null,
            'test3' => M_E
        ];
        $after = $filter($before);

        $this->assertSame(
            [
                'test1' => 22.7,
                'test2' => 0.0,
                'test3' => M_E
            ],
            $after
        );

        try {
            $typeError = [
                'test1' => '22',
                'test2' => 0,
                'test3' => []
            ];
            $filter($typeError);
            $this->fail('Expected a TypeError');
        } catch (\TypeError $ex) {
        }

        $filter->addFilter(
            'test4',
            (new FloatFilter())
                ->setMinimumValue(1.5)
                ->setMaximumValue(2.47)
        );

        $this->assertSame(
            ['test1' => 0.0,'test2' => 0.0,'test3' => 0.0, 'test4' => 0.0],
            $filter(['test4' => 1.4])
        );
        $this->assertSame(
            ['test1' => 0.0,'test2' => 0.0,'test3' => 0.0, 'test4' => 0.0],
            $filter(['test4' => 1.499])
        );
        $this->assertSame(
            ['test1' => 0.0,'test2' => 0.0,'test3' => 0.0, 'test4' => 1.5],
            $filter(['test4' => 1.5])
        );
        $this->assertSame(
            ['test1' => 0.0,'test2' => 0.0,'test3' => 0.0, 'test4' => 2.0],
            $filter(['test4' => 2.0])
        );
        $this->assertSame(
            ['test1' => 0.0,'test2' => 0.0,'test3' => 0.0, 'test4' => 2.45],
            $filter(['test4' => 2.45])
        );
        $this->assertSame(
            ['test1' => 0.0,'test2' => 0.0,'test3' => 0.0, 'test4' => 2.47],
            $filter(['test4' => 2.47])
        );
        $this->assertSame(
            ['test1' => 0.0,'test2' => 0.0,'test3' => 0.0, 'test4' => 0.0],
            $filter(['test4' => 2.471])
        );
    }

    /**
     * @throws Error
     * @throws InvalidDataException
     */
    public function testIntFilter(): void
    {
        $filter = (new GeneralFilterContainer())
            ->addFilter('test1', new IntFilter())
            ->addFilter('test2', new IntFilter())
            ->addFilter('test3', new IntFilter());

        if (!($filter instanceof GeneralFilterContainer)) {
            $this->fail('Type error');
        }

        $before = [
            'test1' => '22',
            'test2' => null,
            'test3' => PHP_INT_MAX
        ];
        $after = $filter($before);

        $this->assertSame(
            [
                'test1' => 22,
                'test2' => 0,
                'test3' => PHP_INT_MAX
            ],
            $after
        );

        try {
            $typeError = [
                'test1' => '22',
                'test2' => 0,
                'test3' => []
            ];
            $filter($typeError);
            $this->fail('Expected a TypeError');
        } catch (\TypeError $ex) {
        }


        try {
            $typeError = [
                'test1' => '22',
                'test2' => 0,
                'test3' => '1.5'
            ];
            $filter($typeError);
            $this->fail('Expected a TypeError');
        } catch (\TypeError $ex) {
        }


        $filter->addFilter(
            'test4',
            (new IntFilter())
                ->setMinimumValue(15)
                ->setMaximumValue(247)
        );

        $this->assertSame(
            ['test1' => 0,'test2' => 0,'test3' => 0, 'test4' => 0],
            $filter(['test4' => 13])
        );
        $this->assertSame(
            ['test1' => 0,'test2' => 0,'test3' => 0, 'test4' => 0],
            $filter(['test4' => 14])
        );
        $this->assertSame(
            ['test1' => 0,'test2' => 0,'test3' => 0, 'test4' => 15],
            $filter(['test4' => 15])
        );
        $this->assertSame(
            ['test1' => 0,'test2' => 0,'test3' => 0, 'test4' => 20],
            $filter(['test4' => 20])
        );
        $this->assertSame(
            ['test1' => 0,'test2' => 0,'test3' => 0, 'test4' => 245],
            $filter(['test4' => 245])
        );
        $this->assertSame(
            ['test1' => 0,'test2' => 0,'test3' => 0, 'test4' => 247],
            $filter(['test4' => 247])
        );
        $this->assertSame(
            ['test1' => 0,'test2' => 0,'test3' => 0, 'test4' => 0],
            $filter(['test4' => 248])
        );
    }

    /**
     * @throws Error
     * @throws InvalidDataException
     */
    public function testStringFilter(): void
    {
        $filter = (new GeneralFilterContainer())
            ->addFilter('test1', new StringFilter())
            ->addFilter('test2', new StringFilter())
            ->addFilter('test3', new StringFilter());

        if (!($filter instanceof GeneralFilterContainer)) {
            $this->fail('Type error');
        }

        $before = [
            'test1' => 22.7,
            'test2' => null,
            'test3' => 'abcdefg'
        ];
        $after = $filter($before);

        $this->assertSame(
            [
                'test1' => '22.7',
                'test2' => '',
                'test3' => 'abcdefg'
            ],
            $after
        );

        try {
            $typeError = [
                'test1' => '22',
                'test2' => 0,
                'test3' => []
            ];
            $filter($typeError);
            $this->fail('Expected a TypeError');
        } catch (\TypeError $ex) {
        }
    }

    /**
     * @throws InvalidDataException
     */
    public function testStringRegex(): void
    {
        $filter = new GeneralFilterContainer();
        $filter->addFilter(
            'test1',
            (new StringFilter())->setPattern('^[a-z]+$')
        );
        $after = $filter(['test1' => 'abcdef']);

        $this->assertSame(
            ['test1' => 'abcdef'],
            $after
        );
    }

    public static function requiredFields(): iterable
    {
        yield 'string' => [new StringFilter(), ''];
        yield 'integer' => [new IntFilter(), 0];
        yield 'float' => [new FloatFilter(), 0.0];
        yield 'boolean' => [new BoolFilter(), false];
        yield 'string array' => [new StringArrayFilter(), []];
        yield 'integer array' => [new IntArrayFilter(), []];
        yield 'strict array' => [new StrictArrayFilter('int', 'string'), []];
    }

    #[DataProvider('requiredFields')]
    public function testRequiredDistinguishesMissingFromPresent(InputFilter $filter, mixed $value): void
    {
        $this->assertSame($value, $filter->process(null));

        $filter->addCallback([InputFilter::class, 'required']);
        $container = new GeneralFilterContainer();
        $container->addFilter('field', $filter);
        $this->assertSame(['field' => $value], $container(['field' => $value]));

        $this->expectException(InvalidDataException::class);
        $container([]);
    }

    public function testRequiredRejectsOutOfRangeInteger(): void
    {
        $filter = (new IntFilter())
            ->setMinimumValue(1)
            ->addCallback([InputFilter::class, 'required']);

        $this->expectException(InvalidDataException::class);
        $filter->process(0);
    }

    #[TestWith([''])]
    #[TestWith([null])]
    public function testNonEmptyRejectsEmptyOrMissingString(?string $value): void
    {
        $filter = (new StringFilter())->addCallback([StringFilter::class, 'nonEmpty']);

        $this->expectException(InvalidDataException::class);
        $filter->process($value);
    }

    public function testCallbacksPreserveStringZero(): void
    {
        $filter = (new StringFilter())->setDefault('fallback');
        $this->assertSame('fallback', $filter->process(null));
        $this->assertSame('0', $filter->process('0'));

        $filter->addCallback([StringFilter::class, 'nonEmpty'])
            ->addCallback(static fn(string $value): string => 'code-' . $value);
        $this->assertSame('code-0', $filter->process('0'));
    }

    public function testRequiredSeesNullReturnedByPreviousCallback(): void
    {
        $filter = (new StringFilter())
            ->addCallback(static fn(string $value): ?string => null)
            ->addCallback([InputFilter::class, 'required']);

        $this->expectException(InvalidDataException::class);
        $filter->process('input');
    }

    public function testRequiredCardNumberRejectsMissingInput(): void
    {
        $filter = new CreditCardNumberFilter();
        $this->assertSame('', $filter->process(null));

        $filter->addCallback([InputFilter::class, 'required']);
        $this->expectException(InvalidDataException::class);
        $filter->process(null);
    }

    public function testOptionalIntegerArrayUsesElementDefaultOnlyForElements(): void
    {
        $filter = (new IntArrayFilter())->setDefault(7);
        $this->assertSame([], $filter->process(null));
        $this->assertSame([7], $filter->process([null]));
    }

    public function testSecondInstanceValidatorRuns(): void
    {
        $filter = new class extends StringFilter {
            public function normalize($value): string
            {
                return trim($value);
            }
            public function reject($value)
            {
                throw new InvalidDataException('Rejected');
            }
        };
        $filter->addThisCallback('normalize')->addThisCallback('reject');
        $this->expectException(InvalidDataException::class);
        $filter->process(' attacker ');
    }

    public function testConfiguredRejectionIsEnforced(): void
    {
        $rule = (new StringFilter())->setPattern('0');
        $container = new GeneralFilterContainer();
        $container->addFilter('code', $rule);
        $input = ['code' => 'x'];
        $rejected = false;
        try {
            $result = $container($input);
            if ($result['code'] !== 'x') {
                throw new RuntimeException('Unexpected returned value; cannot establish the declared bypass');
            }
        } catch (InvalidDataException $error) {
            if ($error->getMessage() !== 'Pattern match failed (code).') {
                throw $error;
            }
            $rejected = true;
        }
        $this->assertTrue($rejected, 'StringFilter must reject x when the fixed bare pattern body is 0');
    }
}
