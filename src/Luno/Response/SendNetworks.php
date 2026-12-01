<?php declare(strict_types=1);

namespace Luno\Response;

class SendNetworks extends AbstractResponse
{
  protected $networks;
  
  /**
   * @return \Luno\Types\SendNetwork[]
   */
  public function getNetworks(): array
  {
    if (!isset($this->networks)) {
      return [];
    }
    return $this->networks;
  }

  /**
   * @param \Luno\Types\SendNetwork[] $networks
   */
  public function setNetworks(array $networks)
  {
    $this->networks = $networks;
  }
}

// vi: ft=php
