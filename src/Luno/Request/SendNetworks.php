<?php declare(strict_types=1);

namespace Luno\Request;

class SendNetworks extends AbstractRequest
{
  /**
   * Currency to send
   */
  protected $currency;
  
  /**
   * @return string
   */
  public function getCurrency(): string
  {
    if (!isset($this->currency)) {
      return "";
    }
    return $this->currency;
  }

  /**
   * @param string $currency
   */
  public function setCurrency(string $currency)
  {
    $this->currency = $currency;
  }
}

// vi: ft=php
