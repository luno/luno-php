<?php declare(strict_types=1);

namespace Luno\Request;

class CreateFundingAddress extends AbstractRequest
{
  /**
   * Currency code of the asset.
   */
  protected $asset;

  /**
   * An optional account_id to assign the new Receive Address to. If omitted, Receive Address will be assigned to the default account.
   */
  protected $account_id;

  /**
   * An optional name for the new Receive Address
   */
  protected $name;

  /**
   * The blockchain network to use for the transaction. If none is provided the default network is used
   */
  protected $network;
  
  /**
   * @return string
   */
  public function getAsset(): string
  {
    if (!isset($this->asset)) {
      return "";
    }
    return $this->asset;
  }

  /**
   * @param string $asset
   */
  public function setAsset(string $asset)
  {
    $this->asset = $asset;
  }

  /**
   * @return int
   */
  public function getAccountId(): int
  {
    if (!isset($this->account_id)) {
      return 0;
    }
    return $this->account_id;
  }

  /**
   * @param int $accountId
   */
  public function setAccountId(int $accountId)
  {
    $this->account_id = $accountId;
  }

  /**
   * @return string
   */
  public function getName(): string
  {
    if (!isset($this->name)) {
      return "";
    }
    return $this->name;
  }

  /**
   * @param string $name
   */
  public function setName(string $name)
  {
    $this->name = $name;
  }

  /**
   * @return int
   */
  public function getNetwork(): int
  {
    if (!isset($this->network)) {
      return 0;
    }
    return $this->network;
  }

  /**
   * @param int $network
   */
  public function setNetwork(int $network)
  {
    $this->network = $network;
  }
}

// vi: ft=php
