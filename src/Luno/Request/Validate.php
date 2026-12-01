<?php declare(strict_types=1);

namespace Luno\Request;

class Validate extends AbstractRequest
{
  /**
   * Destination address or email address.
   * 
   * Required for <code>send</code> requests.
   * 
   * <b>Note</b>:
   * <ul>
   * <li>Ethereum addresses must be
   * <a href="https://github.com/ethereum/EIPs/blob/master/EIPS/eip-55.md" target="_blank" rel="nofollow">checksummed</a>.</li>
   * <li>Ethereum validations of email addresses are not supported.</li>
   * </ul>
   */
  protected $address;

  /**
   * AddressName is the optional name under which to store the address as in the address book.
   * 
   * Applies to <code>send</code> requests only.
   */
  protected $address_name;

  /**
   * BeneficiaryName is the name of the counterparty if is it is a private address.
   * Required when is_legal_entity is false, depending on your account's compliance
   * requirements.
   * 
   * Applies to both <code>send</code> and <code>receive</code> requests.
   */
  protected $beneficiary_name;

  /**
   * Country is the ISO 3166-1 country code of the counterparty. Required
   * depending on your account's compliance requirements.
   * 
   * Applies to both <code>send</code> and <code>receive</code> requests.
   */
  protected $country;

  /**
   * Currency is the currency associated with the address.
   * 
   * Applies to <code>send</code> requests only.
   */
  protected $currency;

  /**
   * DateOfBirth is the date of birth of the (non-institutional) counterparty
   * in the form "YYYY-MM-DD". Required when <code>is_legal_entity</code> is false, depending on
   * your account's compliance requirements.
   * 
   * Applies to both <code>send</code> and <code>receive</code> requests.
   */
  protected $date_of_birth;

  /**
   * Optional XRP destination tag. Note that HasDestinationTag must be true if this value is provided.
   * Required when currency is XRP.
   * 
   * Applies to <code>send</code> requests only.
   */
  protected $destination_tag;

  /**
   * ExchangeName is the name of the exchange that the funds were sent from.
   * 
   * Applies to <code>receive</code> requests only. Required when <code>is_private_wallet</code> is false.
   */
  protected $exchange_name;

  /**
   * Optional boolean flag indicating that a XRP destination tag is provided (even if zero).
   * Required when currency is XRP.
   * 
   * Applies to <code>send</code> requests only.
   */
  protected $has_destination_tag;

  /**
   * InstitutionName is the name of the counterparty if is it is a legal entities address.
   * Required when is_legal_entity is true, depending on your account's compliance
   * requirements.
   * 
   * Applies to both <code>send</code> and <code>receive</code> requests.
   */
  protected $institution_name;

  /**
   * IsLegalEntity indicates if the address is for a legal entity and not a private counterparty.
   * If this field is true then the fields BeneficiaryName, Nationality & DateOfBirth should be empty but the
   * fields InstitutionName and Country should be populated.
   * If this field is false and IsSelfSend is false (or empty) then the field InstitutionName should be empty but the
   * fields BeneficiaryName, Nationality & DateOfBirth and Country should be populated.
   * 
   * Applies to both <code>send</code> and <code>receive</code> requests.
   */
  protected $is_legal_entity;

  /**
   * IsPrivateWallet indicates if the address is for private wallet and not held at an exchange.
   * 
   * Applies to both <code>send</code> and <code>receive</code> requests.
   */
  protected $is_private_wallet;

  /**
   * IsSelfSend to indicate that the address belongs to the customer.
   * If this field is true then the remaining optional fields should not
   * be populated.
   * 
   * Applies to both <code>send</code> and <code>receive</code> requests.
   */
  protected $is_self_send;

  /**
   * Optional memo string used to provide account information for ATOM, etc. where it holds "account" information
   * for a generic address. Required for currencies that use memo-based addressing.
   * 
   * Applies to <code>send</code> requests only.
   */
  protected $memo;

  /**
   * Nationality ISO 3166-1 country code of the nationality of the (non-institutional)
   * counterparty. Required when <code>is_legal_entity</code> is false, depending on
   * your account's compliance requirements.
   * 
   * Applies to both <code>send</code> and <code>receive</code> requests.
   */
  protected $nationality;

  /**
   * PaymentID is the Luno payment id of a transaction that has been quarantined.
   * 
   * This field is required only for <code>receive</code> validation requests.
   * 
   * PaymentID is discoverable through the `List pending transactions` request.
   */
  protected $payment_id;

  /**
   * PhysicalAddress is the legal physical address of the counterparty's crypto
   * address. Required depending on your account's compliance requirements.
   * 
   * Applies to both <code>send</code> and <code>receive</code> requests.
   */
  protected $physical_address;

  /**
   * Type is the optional input for the direction of the payment, send or receive.
   * 
   * <code>send</code> screens and registers the counterparty's address as the destination of an outgoing send (the default).
   * 
   * <code>receive</code> submits originator identity information to resolve a quarantined deposit.
   */
  protected $type;

  /**
   * PrivateWalletName is the name of the private wallet. Required when <code>is_private_wallet</code> is
   * true, depending on your account's compliance requirements.
   * 
   * Applies to both <code>send</code> and <code>receive</code> requests.
   */
  protected $wallet_name;
  
  /**
   * @return string
   */
  public function getAddress(): string
  {
    if (!isset($this->address)) {
      return "";
    }
    return $this->address;
  }

  /**
   * @param string $address
   */
  public function setAddress(string $address)
  {
    $this->address = $address;
  }

  /**
   * @return string
   */
  public function getAddressName(): string
  {
    if (!isset($this->address_name)) {
      return "";
    }
    return $this->address_name;
  }

  /**
   * @param string $addressName
   */
  public function setAddressName(string $addressName)
  {
    $this->address_name = $addressName;
  }

  /**
   * @return string
   */
  public function getBeneficiaryName(): string
  {
    if (!isset($this->beneficiary_name)) {
      return "";
    }
    return $this->beneficiary_name;
  }

  /**
   * @param string $beneficiaryName
   */
  public function setBeneficiaryName(string $beneficiaryName)
  {
    $this->beneficiary_name = $beneficiaryName;
  }

  /**
   * @return string
   */
  public function getCountry(): string
  {
    if (!isset($this->country)) {
      return "";
    }
    return $this->country;
  }

  /**
   * @param string $country
   */
  public function setCountry(string $country)
  {
    $this->country = $country;
  }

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

  /**
   * @return string
   */
  public function getDateOfBirth(): string
  {
    if (!isset($this->date_of_birth)) {
      return "";
    }
    return $this->date_of_birth;
  }

  /**
   * @param string $dateOfBirth
   */
  public function setDateOfBirth(string $dateOfBirth)
  {
    $this->date_of_birth = $dateOfBirth;
  }

  /**
   * @return int
   */
  public function getDestinationTag(): int
  {
    if (!isset($this->destination_tag)) {
      return 0;
    }
    return $this->destination_tag;
  }

  /**
   * @param int $destinationTag
   */
  public function setDestinationTag(int $destinationTag)
  {
    $this->destination_tag = $destinationTag;
  }

  /**
   * @return string
   */
  public function getExchangeName(): string
  {
    if (!isset($this->exchange_name)) {
      return "";
    }
    return $this->exchange_name;
  }

  /**
   * @param string $exchangeName
   */
  public function setExchangeName(string $exchangeName)
  {
    $this->exchange_name = $exchangeName;
  }

  /**
   * @return bool
   */
  public function getHasDestinationTag(): bool
  {
    if (!isset($this->has_destination_tag)) {
      return false;
    }
    return $this->has_destination_tag;
  }

  /**
   * @param bool $hasDestinationTag
   */
  public function setHasDestinationTag(bool $hasDestinationTag)
  {
    $this->has_destination_tag = $hasDestinationTag;
  }

  /**
   * @return string
   */
  public function getInstitutionName(): string
  {
    if (!isset($this->institution_name)) {
      return "";
    }
    return $this->institution_name;
  }

  /**
   * @param string $institutionName
   */
  public function setInstitutionName(string $institutionName)
  {
    $this->institution_name = $institutionName;
  }

  /**
   * @return bool
   */
  public function getIsLegalEntity(): bool
  {
    if (!isset($this->is_legal_entity)) {
      return false;
    }
    return $this->is_legal_entity;
  }

  /**
   * @param bool $isLegalEntity
   */
  public function setIsLegalEntity(bool $isLegalEntity)
  {
    $this->is_legal_entity = $isLegalEntity;
  }

  /**
   * @return bool
   */
  public function getIsPrivateWallet(): bool
  {
    if (!isset($this->is_private_wallet)) {
      return false;
    }
    return $this->is_private_wallet;
  }

  /**
   * @param bool $isPrivateWallet
   */
  public function setIsPrivateWallet(bool $isPrivateWallet)
  {
    $this->is_private_wallet = $isPrivateWallet;
  }

  /**
   * @return bool
   */
  public function getIsSelfSend(): bool
  {
    if (!isset($this->is_self_send)) {
      return false;
    }
    return $this->is_self_send;
  }

  /**
   * @param bool $isSelfSend
   */
  public function setIsSelfSend(bool $isSelfSend)
  {
    $this->is_self_send = $isSelfSend;
  }

  /**
   * @return string
   */
  public function getMemo(): string
  {
    if (!isset($this->memo)) {
      return "";
    }
    return $this->memo;
  }

  /**
   * @param string $memo
   */
  public function setMemo(string $memo)
  {
    $this->memo = $memo;
  }

  /**
   * @return string
   */
  public function getNationality(): string
  {
    if (!isset($this->nationality)) {
      return "";
    }
    return $this->nationality;
  }

  /**
   * @param string $nationality
   */
  public function setNationality(string $nationality)
  {
    $this->nationality = $nationality;
  }

  /**
   * @return int
   */
  public function getPaymentId(): int
  {
    if (!isset($this->payment_id)) {
      return 0;
    }
    return $this->payment_id;
  }

  /**
   * @param int $paymentId
   */
  public function setPaymentId(int $paymentId)
  {
    $this->payment_id = $paymentId;
  }

  /**
   * @return string
   */
  public function getPhysicalAddress(): string
  {
    if (!isset($this->physical_address)) {
      return "";
    }
    return $this->physical_address;
  }

  /**
   * @param string $physicalAddress
   */
  public function setPhysicalAddress(string $physicalAddress)
  {
    $this->physical_address = $physicalAddress;
  }

  /**
   * @return string
   */
  public function getType(): string
  {
    if (!isset($this->type)) {
      return "";
    }
    return $this->type;
  }

  /**
   * @param string $type
   */
  public function setType(string $type)
  {
    $this->type = $type;
  }

  /**
   * @return string
   */
  public function getWalletName(): string
  {
    if (!isset($this->wallet_name)) {
      return "";
    }
    return $this->wallet_name;
  }

  /**
   * @param string $walletName
   */
  public function setWalletName(string $walletName)
  {
    $this->wallet_name = $walletName;
  }
}

// vi: ft=php
