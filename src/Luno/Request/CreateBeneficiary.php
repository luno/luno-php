<?php declare(strict_types=1);

namespace Luno\Request;

class CreateBeneficiary extends AbstractRequest
{
  /**
   * Bank account type
   */
  protected $account_type;

  /**
   * Beneficiary bank account number
   */
  protected $bank_account_number;

  /**
   * Bank SWIFT code
   */
  protected $bank_name;

  /**
   * The owner of the recipient account
   */
  protected $bank_recipient;
  
  /**
   * @return string
   */
  public function getAccountType(): string
  {
    if (!isset($this->account_type)) {
      return "";
    }
    return $this->account_type;
  }

  /**
   * @param string $accountType
   */
  public function setAccountType(string $accountType)
  {
    $this->account_type = $accountType;
  }

  /**
   * @return string
   */
  public function getBankAccountNumber(): string
  {
    if (!isset($this->bank_account_number)) {
      return "";
    }
    return $this->bank_account_number;
  }

  /**
   * @param string $bankAccountNumber
   */
  public function setBankAccountNumber(string $bankAccountNumber)
  {
    $this->bank_account_number = $bankAccountNumber;
  }

  /**
   * @return string
   */
  public function getBankName(): string
  {
    if (!isset($this->bank_name)) {
      return "";
    }
    return $this->bank_name;
  }

  /**
   * @param string $bankName
   */
  public function setBankName(string $bankName)
  {
    $this->bank_name = $bankName;
  }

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
