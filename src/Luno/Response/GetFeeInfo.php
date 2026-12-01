<?php declare(strict_types=1);

namespace Luno\Response;

class GetFeeInfo extends AbstractResponse
{
  /**
   * Deprecated: Use maker_fee_buy or maker_fee_sell
   */
  protected $maker_fee;

  /**
   * Fee rate for orders matching as maker buy orders
   */
  protected $maker_fee_buy;

  /**
   * Fee rate for orders matching as maker sell orders
   */
  protected $maker_fee_sell;

  /**
   * Deprecated: Use taker_fee_buy or taker_fee_sell
   */
  protected $taker_fee;

  /**
   * Fee rate for orders matching as taker buy orders
   */
  protected $taker_fee_buy;

  /**
   * Fee rate for orders matching as taker sell orders
   */
  protected $taker_fee_sell;
  protected $thirty_day_volume;
  
  /**
   * @return string
   */
  public function getMakerFee(): string
  {
    if (!isset($this->maker_fee)) {
      return "";
    }
    return $this->maker_fee;
  }

  /**
   * @param string $makerFee
   */
  public function setMakerFee(string $makerFee)
  {
    $this->maker_fee = $makerFee;
  }

  /**
   * @return string
   */
  public function getMakerFeeBuy(): string
  {
    if (!isset($this->maker_fee_buy)) {
      return "";
    }
    return $this->maker_fee_buy;
  }

  /**
   * @param string $makerFeeBuy
   */
  public function setMakerFeeBuy(string $makerFeeBuy)
  {
    $this->maker_fee_buy = $makerFeeBuy;
  }

  /**
   * @return string
   */
  public function getMakerFeeSell(): string
  {
    if (!isset($this->maker_fee_sell)) {
      return "";
    }
    return $this->maker_fee_sell;
  }

  /**
   * @param string $makerFeeSell
   */
  public function setMakerFeeSell(string $makerFeeSell)
  {
    $this->maker_fee_sell = $makerFeeSell;
  }

  /**
   * @return string
   */
  public function getTakerFee(): string
  {
    if (!isset($this->taker_fee)) {
      return "";
    }
    return $this->taker_fee;
  }

  /**
   * @param string $takerFee
   */
  public function setTakerFee(string $takerFee)
  {
    $this->taker_fee = $takerFee;
  }

  /**
   * @return string
   */
  public function getTakerFeeBuy(): string
  {
    if (!isset($this->taker_fee_buy)) {
      return "";
    }
    return $this->taker_fee_buy;
  }

  /**
   * @param string $takerFeeBuy
   */
  public function setTakerFeeBuy(string $takerFeeBuy)
  {
    $this->taker_fee_buy = $takerFeeBuy;
  }

  /**
   * @return string
   */
  public function getTakerFeeSell(): string
  {
    if (!isset($this->taker_fee_sell)) {
      return "";
    }
    return $this->taker_fee_sell;
  }

  /**
   * @param string $takerFeeSell
   */
  public function setTakerFeeSell(string $takerFeeSell)
  {
    $this->taker_fee_sell = $takerFeeSell;
  }

  /**
   * @return string
   */
  public function getThirtyDayVolume(): string
  {
    if (!isset($this->thirty_day_volume)) {
      return "";
    }
    return $this->thirty_day_volume;
  }

  /**
   * @param string $thirtyDayVolume
   */
  public function setThirtyDayVolume(string $thirtyDayVolume)
  {
    $this->thirty_day_volume = $thirtyDayVolume;
  }
}

// vi: ft=php
