<?php declare(strict_types=1);

namespace Luno\Request;

class ListBeneficiaries extends AbstractRequest
{
  /**
   * Bank Recipient name of the beneficiary. The wildcard character * can be used. Example: John* or *Smith or *John*
   */
  protected $bank_recipient;
  
  /**
   * @return string
   */
  public function getBankRecipient(): string
  {
    if (!isset($this->bank_recipient)) {
      return "";
    }
    return $this->bank_recipient;
  }

  /**
   * @param string $bankRecipient
   */
  public function setBankRecipient(string $bankRecipient)
  {
    $this->bank_recipient = $bankRecipient;
  }
}

// vi: ft=php
