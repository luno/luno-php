<?php declare(strict_types=1);

namespace Luno\Response;

class Convert extends AbstractResponse
{
  /**
   * Amount received in the target account after conversion
   */
  protected $converted_amount;

  /**
   * Conversion unique identifier
   */
  protected $id;

  /**
   * Balance of the source account after the conversion
   */
  protected $source_account_balance;

  /**
   * Currency of the source account
   */
  protected $source_currency;

  /**
   * Balance of the target account after the conversion
   */
  protected $target_account_balance;

  /**
   * Currency of the target account
   */
  protected $target_currency;
  
  /**
   * @return float
   */
  public function getConvertedAmount(): float
  {
    if (!isset($this->converted_amount)) {
      return 0;
    }
    return $this->converted_amount;
  }

  /**
   * @param float $convertedAmount
   */
  public function setConvertedAmount(float $convertedAmount)
  {
    $this->converted_amount = $convertedAmount;
  }

  /**
   * @return string
   */
  public function getId(): string
  {
    if (!isset($this->id)) {
      return "";
    }
    return $this->id;
  }

  /**
   * @param string $id
   */
  public function setId(string $id)
  {
    $this->id = $id;
  }

  /**
   * @return float
   */
  public function getSourceAccountBalance(): float
  {
    if (!isset($this->source_account_balance)) {
      return 0;
    }
    return $this->source_account_balance;
  }

  /**
   * @param float $sourceAccountBalance
   */
  public function setSourceAccountBalance(float $sourceAccountBalance)
  {
    $this->source_account_balance = $sourceAccountBalance;
  }

  /**
   * @return string
   */
  public function getSourceCurrency(): string
  {
    if (!isset($this->source_currency)) {
      return "";
    }
    return $this->source_currency;
  }

  /**
   * @param string $sourceCurrency
   */
  public function setSourceCurrency(string $sourceCurrency)
  {
    $this->source_currency = $sourceCurrency;
  }

  /**
   * @return float
   */
  public function getTargetAccountBalance(): float
  {
    if (!isset($this->target_account_balance)) {
      return 0;
    }
    return $this->target_account_balance;
  }

  /**
   * @param float $targetAccountBalance
   */
  public function setTargetAccountBalance(float $targetAccountBalance)
  {
    $this->target_account_balance = $targetAccountBalance;
  }

  /**
   * @return string
   */
  public function getTargetCurrency(): string
  {
    if (!isset($this->target_currency)) {
      return "";
    }
    return $this->target_currency;
  }

  /**
   * @param string $targetCurrency
   */
  public function setTargetCurrency(string $targetCurrency)
  {
    $this->target_currency = $targetCurrency;
  }
}

// vi: ft=php
