<?php declare(strict_types=1);

namespace Luno\Request;

class Convert extends AbstractRequest
{
  /**
   * Amount to convert from the source account. Must be positive.
   */
  protected $amount;

  /**
   * A unique key to prevent duplicate conversions. If a conversion with the same key
   * already exists and completed successfully, the original result is returned.
   * Use a new key to retry a failed conversion.
   */
  protected $idempotency_key;

  /**
   * The account to convert funds from.
   */
  protected $source_account_id;

  /**
   * The account to receive the converted funds.
   */
  protected $target_account_id;
  
  /**
   * @return float
   */
  public function getAmount(): float
  {
    if (!isset($this->amount)) {
      return 0;
    }
    return $this->amount;
  }

  /**
   * @param float $amount
   */
  public function setAmount(float $amount)
  {
    $this->amount = $amount;
  }

  /**
   * @return string
   */
  public function getIdempotencyKey(): string
  {
    if (!isset($this->idempotency_key)) {
      return "";
    }
    return $this->idempotency_key;
  }

  /**
   * @param string $idempotencyKey
   */
  public function setIdempotencyKey(string $idempotencyKey)
  {
    $this->idempotency_key = $idempotencyKey;
  }

  /**
   * @return int
   */
  public function getSourceAccountId(): int
  {
    if (!isset($this->source_account_id)) {
      return 0;
    }
    return $this->source_account_id;
  }

  /**
   * @param int $sourceAccountId
   */
  public function setSourceAccountId(int $sourceAccountId)
  {
    $this->source_account_id = $sourceAccountId;
  }

  /**
   * @return int
   */
  public function getTargetAccountId(): int
  {
    if (!isset($this->target_account_id)) {
      return 0;
    }
    return $this->target_account_id;
  }

  /**
   * @param int $targetAccountId
   */
  public function setTargetAccountId(int $targetAccountId)
  {
    $this->target_account_id = $targetAccountId;
  }
}

// vi: ft=php
