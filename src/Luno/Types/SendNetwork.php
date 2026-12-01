<?php declare(strict_types=1);

namespace Luno\Types;

class SendNetwork
{
  protected $id;

  /**
   * The network name
   */
  protected $name;

  /**
   * The native currency for the network
   */
  protected $native_currency;
  
  /**
   * @return int
   */
  public function getId(): int
  {
    if (!isset($this->id)) {
      return 0;
    }
    return $this->id;
  }

  /**
   * @param int $id
   */
  public function setId(int $id)
  {
    $this->id = $id;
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
   * @return string
   */
  public function getNativeCurrency(): string
  {
    if (!isset($this->native_currency)) {
      return "";
    }
    return $this->native_currency;
  }

  /**
   * @param string $nativeCurrency
   */
  public function setNativeCurrency(string $nativeCurrency)
  {
    $this->native_currency = $nativeCurrency;
  }

}

// vi: ft=php
