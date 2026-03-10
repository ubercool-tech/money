<?php

namespace Money;

use DomainException;
use Money\Exception\MoneyException;

/**
 * General component of an abstracted monetary unit
 *
 * 1) Operates with both the Major part of the monetary unit (e.g., Złoty) and the Minor part (e.g., Grosz)
 * 2) Has a fixed precision of the indivisible (minor) part: 2 decimal places
 * 3) Intended for use in all financial operations across external domains and areas of the application
 * 4) Component methods comply with the SOLID Single Responsibility Principle
 *      and are responsible only for arithmetic operations related to money
 * 5) The component preserves invariants and ensures its own consistency
 *
 */
final class Money
{
    /**
     * @param int $minorUnitAmount Minor currency value
     *
     * @throws MoneyException
     */
    public function __construct(
        readonly int $minorUnitAmount = 0
    ) {
        if ($minorUnitAmount < 0) {
            throw new MoneyException('Minor unit amount must be greater than 0');
        }
    }


    /**
     * Object Creation From Major unit
     *
     * @param string|int|float $majorUnitAmount
     *
     * @return Money
     *
     * @throws MoneyException
     */
    public static function buildFromMajorUnit(
        string|int|float $majorUnitAmount,
    ): self
    {
        if (!is_numeric($majorUnitAmount)) {
            throw new MoneyException('$majorUnitAmount should be numeric');
        }

        return new self((int) round((float) $majorUnitAmount * 100));
    }

    /**
     * @param Money ...$a
     *
     * @return self
     *
     * @throws DomainException|MoneyException
     */
    public static function min(self ...$a): self
    {
        return new self(
            min(
                array_map(
                    fn(self $m) => $m->getMinorUnitAmount(),
                    $a
                )
            )
        );
    }

    /**
     * @return float
     */
    public function getMajorUnitAmount(): float
    {
        return $this->minorUnitAmount / 100;
    }

    /**
     * @return int
     */
    public function getMinorUnitAmount(): int
    {
        return $this->minorUnitAmount;
    }

    /**
     * @param Money $money
     *
     * @return self
     *
     * @throws MoneyException
     */
    public function sum(Money $money): self
    {
        return new self($this->minorUnitAmount + $money->minorUnitAmount);
    }

    /**
     * @param Money $money
     *
     * @return self
     *
     * @throws MoneyException
     */
    public function subtract(Money $money): self
    {
        return new self($this->minorUnitAmount - $money->minorUnitAmount);
    }

    /**
     * @param int|float $value
     *
     * @return Money
     *
     * @throws MoneyException
     */
    public function multiply(int|float $value): self
    {
        return new self((int) round($this->minorUnitAmount * $value));
    }

    /**
     * @param int|float $value
     *
     * @return Money
     *
     * @throws MoneyException
     */
    public function divide(int|float $value): self
    {
        return new self((int) round($this->minorUnitAmount / $value));
    }

    /**
     * @return bool
     */
    public function isZero(): bool
    {
        return $this->minorUnitAmount === 0;
    }

    /**
     *
     * @return bool
     */
    public function isPositive(): bool
    {
        return $this->minorUnitAmount > 0;
    }

    /**
     * Is value greater than in passed parameter
     *
     * @param Money $value
     *
     * @return bool
     */
    public function isGreaterThen(Money $value): bool
    {
        return $this->minorUnitAmount > $value->getMinorUnitAmount();
    }

    /**
     * Is value greater or equal than in passed parameter
     *
     * @param Money $value
     *
     * @return bool
     */
    public function isGreaterOrEqualTo(Money $value): bool
    {
        return $this->minorUnitAmount >= $value->getMinorUnitAmount();
    }

    /**
     * Is value less or equal than in passed parameter
     *
     * @param Money $value
     *
     * @return bool
     */
    public function isLessOrEqualTo(Money $value): bool
    {
        return $this->minorUnitAmount <= $value->getMinorUnitAmount();
    }

    /**
     * Is value less than in passed parameter
     *
     * @param Money $value
     *
     * @return bool
     */
    public function isLessThen(Money $value): bool
    {

        return $this->minorUnitAmount < $value->getMinorUnitAmount();
    }

    /**
     * @param Money $value
     *
     * @return bool
     */
    public function equals(Money $value): bool
    {
        return $this->minorUnitAmount === $value->getMinorUnitAmount();
    }

    /**
     * @return Money|$this
     */
    public function getPositive(): self
    {
        if (!$this->isPositive()) {
            return new self();
        }

        return $this;
    }
}
