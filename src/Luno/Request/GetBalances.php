<?php declare(strict_types=1);

namespace Luno\Request;

class GetBalances extends AbstractRequest
{
  /**
   * Only return balances for wallets of these types (if not provided, all
   * account types are returned). To filter by multiple types, pass the
   * parameter multiple times, e.g. `account_type=SPOT&account_type=SPOT_MARGIN`.
   */
  protected $account_type;

  /**
   * Only return balances for wallets with these currencies (if not provided,
   * all balances will be returned). To request balances for multiple currencies,
   * pass the parameter multiple times,
   * e.g. `assets=XBT&assets=ETH`.
   */
  protected $assets;
  
  /**
   * @return \Luno\Types\string[]
   */
  public function getAccountType(): array
  {
    if (!isset($this->account_type)) {
      return [];
    }
    return $this->account_type;
  }

  /**
   * @param \Luno\Types\string[] $accountType
   */
  public function setAccountType(array $accountType)
  {
    $this->account_type = $accountType;
  }

  /**
   * @return \Luno\Types\string[]
   */
  public function getAssets(): array
  {
    if (!isset($this->assets)) {
      return [];
    }
    return $this->assets;
  }

  /**
   * @param \Luno\Types\string[] $assets
   */
  public function setAssets(array $assets)
  {
    $this->assets = $assets;
  }
}

// vi: ft=php
